<?php
namespace ElementsHeroAddons\Elementor;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Installer class
 */
class Installer {

    /**
     * Run the installer
     *
     * @return void
     */
    public function run() {
        // $this->deactivate();
        $this->add_version();
        // $this->disable_pro_elemets();
        // $this->add_redirection_flag();
    }

    /**
     * Add time and version on DB
     */
    public function add_version() {
        $installed = get_option( 'move_installed' );

        if ( ! $installed ) {
            update_option( 'move_installed', time() );
        }

        // update_option( 'MOVE_ADDONS_VERSION', MOVE_ADDONS_VERSION );
    }


}
