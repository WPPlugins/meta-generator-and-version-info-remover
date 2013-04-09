<?php
/*
Plugin Name: Meta Generator and Version Info Remover
Plugin URI: http://pankajgurudeb.blogspot.in/2013/04/meta-generator-and-version-info-remover.html
Description: This plugin will remove the version information that gets appended to enqueued style and script URLs. It will also remove the Meta Generator in the head and in RSS feeds. Adds a bit of obfuscation to hide the WordPress version number and generator tag that many sniffers detect automatically from view source. But always remember to keep your WordPress updated.
Author: Pankaj Kumar Mondal
Author URI: http://pankajgurudeb.blogspot.com
Tags: remove, version, generator, security, meta, appended version, css ver, js ver, meta generator
Version: 1.0
License: GPLv2 or later.
License URI: http://www.gnu.org/licenses/gpl-2.0.html
*/

/**
 * Function to make the generator blank. Removes the meta tag in the head also.
 */
function pkm_remove_wp_version_generator() {
	return '';
}
/**
 * Hook into the generator.
 */
add_filter('the_generator', 'pkm_remove_wp_version_generator');


/**
 *  remove wp version param from any enqueued scripts (using wp_enqueue_script()) or styles (using wp_enqueue_style()).
 */
function pkm_remove_appended_version_script_style( $target_url ) {
	/* check if "ver=" argument exists in the url or not */	
    if(strpos( $target_url, 'ver=' )) {
        $target_url = remove_query_arg( 'ver', $target_url );
	}
    return $target_url;
}

/**
 * Priority set to 20000. Higher numbers correspond with later execution.
 * Hook into the style loader and remove the version information.
 */
add_filter('style_loader_src', 'pkm_remove_appended_version_script_style', 20000);

/**
 * Hook into the script loader and remove the version information.
 */
add_filter('script_loader_src', 'pkm_remove_appended_version_script_style', 20000);

?>
