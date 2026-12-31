<?php

declare(strict_types=1);

namespace Appsero\Tests;

use Appsero\Tests\Stub\ClientStub;
use Appsero\Updater;
use Brain\Monkey;
use Brain\Monkey\Actions;
use Brain\Monkey\Filters;
use Brain\Monkey\Functions;
use PHPUnit\Framework\TestCase;

class UpdaterTest extends TestCase
{
    /**
     * @var ClientStub
     */
    private $client;

    protected function setUp(): void
    {
        parent::setUp();
        Monkey\setUp();

        Functions\when( 'sanitize_key' )->returnArg();
        Functions\when( 'sanitize_text_field' )->returnArg();
        Functions\when( 'is_multisite' )->justReturn( false );
        Functions\when( 'get_transient' )->justReturn( false );
        Functions\when( 'set_transient' )->justReturn( true );
        Functions\when( 'wp_remote_retrieve_body' )->justReturn( '' );

        $GLOBALS['pagenow'] = 'index.php';

        $this->client = new ClientStub();
    }

    protected function tearDown(): void
    {
        unset( $GLOBALS['pagenow'] );
        Monkey\tearDown();
        parent::tearDown();
    }

    /**
     * Build the version-info object that Updater caches in a transient.
     *
     * @param string $new_version
     * @return object
     */
    private function version_info( string $new_version )
    {
        $info = new \stdClass();
        $info->name        = 'Happy Elementor Addons Pro';
        $info->slug        = 'happy-elementor-addons-pro';
        $info->new_version = $new_version;

        return $info;
    }

    /**
     * The bug: these filters were only registered inside admin_init, so they did
     * not exist during the WP-Cron request that drives auto-updates, leaving the
     * plugin out of the update_plugins transient and blanking its Automatic
     * Updates column.
     *
     * @see https://github.com/getdokan/client-issue/issues/492
     */
    public function test_plugin_update_transient_filter_is_registered_on_every_request(): void
    {
        Filters\expectAdded( 'pre_set_site_transient_update_plugins' )->once();

        new Updater( $this->client );
    }

    public function test_plugins_api_filter_is_registered_on_every_request(): void
    {
        Filters\expectAdded( 'plugins_api' )->once();

        new Updater( $this->client );
    }

    public function test_admin_only_ui_is_still_deferred_to_admin_init(): void
    {
        Actions\expectAdded( 'admin_init' )->once();

        new Updater( $this->client );
    }

    public function test_theme_client_does_not_register_plugin_filters(): void
    {
        $this->client->type = 'theme';

        Filters\expectAdded( 'pre_set_site_transient_update_themes' )->once();
        Filters\expectAdded( 'pre_set_site_transient_update_plugins' )->never();
        Filters\expectAdded( 'plugins_api' )->never();

        new Updater( $this->client );
    }

    public function test_check_plugin_update_adds_plugin_to_response_when_newer_version_exists(): void
    {
        $this->client->project_version = '1.0.0';

        Functions\when( 'get_transient' )->justReturn( $this->version_info( '2.0.0' ) );

        $updater = new Updater( $this->client );

        $result = $updater->check_plugin_update( new \stdClass() );

        $this->assertArrayHasKey( $this->client->basename, (array) $result->response );
        $this->assertSame( '2.0.0', $result->response[ $this->client->basename ]->new_version );
    }

    /**
     * no_update matters as much as response: WP_Plugins_List_Table sets
     * 'update-supported' => true from EITHER bucket, and without it the
     * Automatic Updates column renders as unavailable.
     */
    public function test_check_plugin_update_adds_plugin_to_no_update_when_already_current(): void
    {
        $this->client->project_version = '2.0.0';

        Functions\when( 'get_transient' )->justReturn( $this->version_info( '2.0.0' ) );

        $updater = new Updater( $this->client );

        $result = $updater->check_plugin_update( new \stdClass() );

        $this->assertArrayHasKey( $this->client->basename, (array) $result->no_update );
        $this->assertArrayNotHasKey( $this->client->basename, (array) ( $result->response ?? [] ) );
    }

    public function test_check_plugin_update_tolerates_non_object_transient(): void
    {
        Functions\when( 'get_transient' )->justReturn( $this->version_info( '2.0.0' ) );

        $updater = new Updater( $this->client );

        $result = $updater->check_plugin_update( false );

        $this->assertIsObject( $result );
        $this->assertArrayHasKey( $this->client->basename, (array) $result->response );
    }

    /**
     * AppSero only includes `package` in the version-info payload when the
     * license resolves to ACTIVE (appsero-api ReleaseResponseService); `new_version`
     * is returned regardless. Making cron work (this branch) means a package-less
     * entry now reaches WP_Automatic_Updater, which has no package guard (unlike
     * the admin UI, which does). Without `disable_autoupdate`, should_update()
     * returns true and WordPress emails the admin a failed-auto-update notice on
     * every cron run, forever. The entry must still land in `response` so the
     * update row and license-renewal prompt keep rendering.
     */
    public function test_check_plugin_update_sets_disable_autoupdate_when_package_is_missing(): void
    {
        $this->client->project_version = '1.0.0';

        // Deliberately no `package` - the shape AppSero returns for a premium
        // plugin whose license is expired, inactive, or never entered.
        Functions\when( 'get_transient' )->justReturn( $this->version_info( '2.0.0' ) );

        $updater = new Updater( $this->client );

        $result = $updater->check_plugin_update( new \stdClass() );

        $this->assertArrayHasKey( $this->client->basename, (array) $result->response );
        $this->assertTrue( $result->response[ $this->client->basename ]->disable_autoupdate );
    }

    /**
     * The converse: a licensed site (package present) must keep auto-updating
     * exactly as before. Guards against over-applying the flag.
     */
    public function test_check_plugin_update_does_not_set_disable_autoupdate_when_package_is_present(): void
    {
        $this->client->project_version = '1.0.0';

        $version_info          = $this->version_info( '2.0.0' );
        $version_info->package = 'https://api.appsero.com/download/happy-elementor-addons-pro.zip';

        Functions\when( 'get_transient' )->justReturn( $version_info );

        $updater = new Updater( $this->client );

        $result = $updater->check_plugin_update( new \stdClass() );

        $this->assertArrayHasKey( $this->client->basename, (array) $result->response );
        $this->assertFalse( property_exists( $result->response[ $this->client->basename ], 'disable_autoupdate' ) );
    }

    /**
     * disable_autoupdate is only meaningful on a response entry, so it must not
     * be set when the entry lands in no_update.
     */
    public function test_check_plugin_update_does_not_set_disable_autoupdate_when_entry_is_no_update(): void
    {
        $this->client->project_version = '2.0.0';

        // No package (inactive-license shape) but already current, so this entry
        // goes to no_update, not response.
        Functions\when( 'get_transient' )->justReturn( $this->version_info( '2.0.0' ) );

        $updater = new Updater( $this->client );

        $result = $updater->check_plugin_update( new \stdClass() );

        $this->assertArrayHasKey( $this->client->basename, (array) $result->no_update );
        $this->assertFalse( property_exists( $result->no_update[ $this->client->basename ], 'disable_autoupdate' ) );
    }

    /**
     * Back get_transient()/set_transient() with an array, so a test can follow
     * the cache across several calls the way several requests would.
     *
     * @param array $values Transients that already exist, keyed by name.
     * @return \ArrayObject Stored transients: name => [ value, ttl ].
     */
    private function use_transient_store( array $values = [] ): \ArrayObject
    {
        $store = new \ArrayObject();

        foreach ( $values as $key => $value ) {
            $store[ $key ] = [ $value, null ];
        }

        Functions\when( 'get_transient' )->alias(
            function ( $key ) use ( $store ) {
                if ( ! isset( $store[ $key ] ) ) {
                    return false;
                }

                $value = $store[ $key ][0];

                return is_object( $value ) ? clone $value : $value;
            }
        );

        Functions\when( 'set_transient' )->alias(
            function ( $key, $value, $ttl = 0 ) use ( $store ) {
                $store[ $key ] = [ is_object( $value ) ? clone $value : $value, $ttl ];

                return true;
            }
        );

        return $store;
    }

    /**
     * Make the update server answer with the given body, or with a WP_Error when null.
     *
     * @param string|null $body
     * @return void
     */
    private function server_answers( ?string $body ): void
    {
        Functions\when( 'is_wp_error' )->justReturn( null === $body );
        Functions\when( 'wp_remote_retrieve_body' )->justReturn( (string) $body );
    }

    private function cache_key(): string
    {
        return 'appsero_' . md5( $this->client->slug ) . '_version_info';
    }

    public function failed_answers(): array
    {
        return [
            'timeout or connection error' => [ null ],
            '503 with a JSON body'        => [ '{"message":"Service Unavailable"}' ],
            'empty body'                  => [ '' ],
        ];
    }

    /**
     * The bug: a failed check was not remembered, so every following request
     * repeated a blocking call that can take 30 seconds to time out.
     *
     * @see https://github.com/getdokan/plugin-internal-tasks/issues/3008
     *
     * @dataProvider failed_answers
     */
    public function test_failed_check_is_not_repeated_while_it_is_remembered( ?string $body ): void
    {
        $store = $this->use_transient_store();
        $this->server_answers( $body );

        $updater = new Updater( $this->client );

        $updater->check_plugin_update( new \stdClass() );
        $updater->check_plugin_update( new \stdClass() );

        $this->assertSame( 1, $this->client->send_request_calls );
        $this->assertSame( 5 * MINUTE_IN_SECONDS, $store[ $this->cache_key() . '_failed' ][1] );
        $this->assertArrayNotHasKey( $this->cache_key(), $store );
        $this->assertArrayNotHasKey( $this->cache_key() . '_last_good', $store );
    }

    /**
     * WordPress rebuilds the update_plugins transient from scratch. If the plugin
     * is left out because one check failed, the update stays hidden until the next
     * rebuild, which can be 12 hours later.
     */
    public function test_known_update_survives_a_failed_check_after_the_cache_expired(): void
    {
        $store = $this->use_transient_store();
        $this->server_answers( json_encode( $this->version_info( '2.0.0' ) ) );

        $updater = new Updater( $this->client );
        $updater->check_plugin_update( new \stdClass() );

        $this->assertSame( 24 * HOUR_IN_SECONDS, $store[ $this->cache_key() . '_last_good' ][1] );

        unset( $store[ $this->cache_key() ] ); // The three hours are over.
        $this->server_answers( null );

        $failed     = $updater->check_plugin_update( new \stdClass() );
        $remembered = $updater->check_plugin_update( new \stdClass() );

        $this->assertSame( 2, $this->client->send_request_calls );
        $this->assertSame( '2.0.0', $failed->response[ $this->client->basename ]->new_version );
        $this->assertSame( '2.0.0', $remembered->response[ $this->client->basename ]->new_version );
    }

    public function test_blocked_update_stays_hidden_when_the_check_fails_after_the_cache_expired(): void
    {
        $GLOBALS['pagenow'] = 'plugins.php';

        $version_info                   = $this->version_info( '2.0.0' );
        $version_info->required_plugins = (object) [ 'missing-plugin' => '1.0.0' ];

        $this->use_transient_store( [ $this->cache_key() . '_last_good' => $version_info ] );
        $this->server_answers( null );
        Functions\when( 'get_plugins' )->justReturn( [] );

        Filters\expectAdded( 'site_transient_update_plugins' )->once();

        ( new Updater( $this->client ) )->admin_init();
    }

    /**
     * Theme answers have no name, so they are never read from the three hour cache.
     */
    public function test_known_theme_update_survives_a_failed_check(): void
    {
        $this->client->type = 'theme';

        $this->use_transient_store();
        $this->server_answers( json_encode( [ 'slug' => $this->client->slug, 'new_version' => '2.0.0' ] ) );

        $updater = new Updater( $this->client );
        $updater->check_theme_update( new \stdClass() );

        $this->server_answers( null );

        $result = $updater->check_theme_update( new \stdClass() );

        $this->assertSame( '2.0.0', $result->response[ $this->client->slug ]['new_version'] );
    }

    public function test_check_runs_again_once_the_failure_is_forgotten(): void
    {
        $store = $this->use_transient_store();
        $this->server_answers( null );

        $updater = new Updater( $this->client );
        $updater->check_plugin_update( new \stdClass() );

        unset( $store[ $this->cache_key() . '_failed' ] ); // The 5 minutes are over.
        $this->server_answers( json_encode( $this->version_info( '2.0.0' ) ) );

        $result = $updater->check_plugin_update( new \stdClass() );

        $this->assertSame( 2, $this->client->send_request_calls );
        $this->assertArrayHasKey( $this->client->basename, $result->response );
    }

    public function test_successful_check_is_cached_for_three_hours_and_not_marked_as_failed(): void
    {
        $store = $this->use_transient_store();
        $this->server_answers( json_encode( $this->version_info( '2.0.0' ) ) );

        $updater = new Updater( $this->client );

        $updater->check_plugin_update( new \stdClass() );
        $updater->check_plugin_update( new \stdClass() );

        $this->assertSame( 1, $this->client->send_request_calls );
        $this->assertSame( 3 * HOUR_IN_SECONDS, $store[ $this->cache_key() ][1] );
        $this->assertArrayNotHasKey( $this->cache_key() . '_failed', $store );
    }

    public function test_update_check_waits_ten_seconds_at_most(): void
    {
        $this->use_transient_store();
        $this->server_answers( null );

        ( new Updater( $this->client ) )->check_plugin_update( new \stdClass() );

        $this->assertSame( 10, $this->client->request_timeout );
    }

    public function test_updates_page_asks_the_server_even_when_version_info_is_cached(): void
    {
        $GLOBALS['pagenow'] = 'update-core.php';

        $this->use_transient_store( [ $this->cache_key() => $this->version_info( '2.0.0' ) ] );
        $this->server_answers( json_encode( $this->version_info( '3.0.0' ) ) );

        $updater = new Updater( $this->client );

        $result = $updater->check_plugin_update( new \stdClass() );

        $this->assertSame( 1, $this->client->send_request_calls );
        $this->assertSame( '3.0.0', $result->response[ $this->client->basename ]->new_version );
    }

    /**
     * The Updates page looks the version up several times per request. When the
     * server is down it must wait once, and must not drop an update that is
     * still in the cache.
     */
    public function test_updates_page_falls_back_to_cached_version_info_when_the_check_fails(): void
    {
        $GLOBALS['pagenow'] = 'update-core.php';

        $this->use_transient_store( [ $this->cache_key() => $this->version_info( '2.0.0' ) ] );
        $this->server_answers( null );

        $updater = new Updater( $this->client );

        $first  = $updater->check_plugin_update( new \stdClass() );
        $second = $updater->check_plugin_update( new \stdClass() );

        $this->assertSame( 1, $this->client->send_request_calls );
        $this->assertSame( '2.0.0', $first->response[ $this->client->basename ]->new_version );
        $this->assertSame( '2.0.0', $second->response[ $this->client->basename ]->new_version );
    }

    public function admin_requests(): array
    {
        return [
            'dashboard'          => [ 'index.php', null, 0 ],
            'post editor'        => [ 'post.php', null, 0 ],
            'unrelated ajax'     => [ 'admin-ajax.php', 'heartbeat', 0 ],
            'ajax, no action'    => [ 'admin-ajax.php', null, 0 ],
            'plugins screen'     => [ 'plugins.php', null, 1 ],
            'updates page'       => [ 'update-core.php', null, 1 ],
            'plugin update'      => [ 'update.php', null, 1 ],
            'ajax plugin update' => [ 'admin-ajax.php', 'update-plugin', 1 ],
        ];
    }

    /**
     * The required-plugins check only matters where updates are listed or
     * installed, so other admin requests must not wait for the update server.
     *
     * @dataProvider admin_requests
     */
    public function test_admin_init_asks_the_server_only_where_updates_are_handled( string $page, ?string $action, int $calls ): void
    {
        $GLOBALS['pagenow'] = $page;

        if ( null !== $action ) {
            $_REQUEST['action'] = $action;
        }

        $this->use_transient_store();
        $this->server_answers( null );

        ( new Updater( $this->client ) )->admin_init();

        unset( $_REQUEST['action'] );

        $this->assertSame( $calls, $this->client->send_request_calls );
    }

    /**
     * The admin menu shows an update count on every screen, so a blocked update
     * must stay hidden there too, using the cached version info.
     */
    public function test_blocked_update_stays_hidden_on_other_screens_without_asking_the_server(): void
    {
        $version_info                   = $this->version_info( '2.0.0' );
        $version_info->required_plugins = (object) [ 'missing-plugin' => '1.0.0' ];

        $this->use_transient_store( [ $this->cache_key() => $version_info ] );
        Functions\when( 'get_plugins' )->justReturn( [] );

        Filters\expectAdded( 'site_transient_update_plugins' )->once();

        ( new Updater( $this->client ) )->admin_init();

        $this->assertSame( 0, $this->client->send_request_calls );
    }

    public function test_ajax_update_hides_a_blocked_update_when_nothing_is_cached(): void
    {
        $GLOBALS['pagenow'] = 'admin-ajax.php';
        $_REQUEST['action'] = 'update-plugin';

        $version_info                   = $this->version_info( '2.0.0' );
        $version_info->required_plugins = (object) [ 'missing-plugin' => '1.0.0' ];

        $this->use_transient_store();
        $this->server_answers( json_encode( $version_info ) );
        Functions\when( 'get_plugins' )->justReturn( [] );

        Filters\expectAdded( 'site_transient_update_plugins' )->once();

        ( new Updater( $this->client ) )->admin_init();

        unset( $_REQUEST['action'] );

        $this->assertSame( 1, $this->client->send_request_calls );
    }
}
