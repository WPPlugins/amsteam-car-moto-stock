<?php
/**
 * Template loader for AMSteam Car & Moto Stock front-end pages.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/public
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Amsteam_Template_Loader' ) ) {

	/**
	 * Class Amsteam_Template_Loader.
	 *
	 * @since 1.0.0
	 */
	class Amsteam_Template_Loader {

		/**
		 * Vehicle taxonomies that share the archive-amsteam_car.php template.
		 *
		 * @since  1.0.0
		 * @return array
		 */
		private function get_car_taxonomies() {
			return array(
				'amsteam_car_type',
				'amsteam_car_body',
				'amsteam_car_make',
				'amsteam_car_features',
				'amsteam_car_status',
				'amsteam_car_label',
				'amsteam_car_country',
				'amsteam_car_state',
				'amsteam_car_city',
				'amsteam_car_neighborhood',
			);
		}

		/**
		 * Load custom plugin or theme-overridden template for plugin post types and taxonomies.
		 *
		 * @since  1.0.0
		 * @param  string $template Default WordPress template path.
		 * @return string
		 */
		public function template_loader( $template ) {
			if ( is_embed() ) {
				return $template;
			}

			$default_file = $this->get_template_loader_default_file();

			if ( '' !== $default_file ) {
				$search_files = $this->get_template_loader_files( $default_file );
				$located      = locate_template( $search_files );

				if ( ! $located ) {
					$plugin_template = AMSTEAM_PLUGIN_DIR . 'templates/' . $default_file;
					if ( file_exists( $plugin_template ) ) {
						$located = $plugin_template;
					}
				}

				if ( '' !== $located ) {
					return (string) apply_filters( 'amsteam_template_loader_located', $located, $default_file );
				}
			}

			return $template;
		}

		/**
		 * Determine the default template filename for the current request.
		 *
		 * @since  1.0.0
		 * @return string
		 */
		private function get_template_loader_default_file() {
			$default_file = '';

			if ( is_singular( 'amsteam_car' ) ) {
				$default_file = 'single-amsteam-car.php';
			} elseif ( is_post_type_archive( 'amsteam_car' ) || is_tax( $this->get_car_taxonomies() ) ) {
				$default_file = 'archive-amsteam-car.php';
			} elseif ( is_singular( 'amsteam_manager' ) ) {
				$default_file = 'single-amsteam-manager.php';
			} elseif ( is_post_type_archive( 'amsteam_manager' ) ) {
				$default_file = 'archive-amsteam-manager.php';
			} elseif ( is_tax( 'amsteam_dealer' ) ) {
				$default_file = 'taxonomy-amsteam-dealer.php';
			}

			return (string) apply_filters( 'amsteam_template_loader_default_file', $default_file );
		}

		/**
		 * Get candidate template paths inside the active/parent theme for override support.
		 *
		 * @since  1.0.0
		 * @param  string $default_file Base template file name.
		 * @return array
		 */
		private function get_template_loader_files( $default_file ) {
			$templates   = (array) apply_filters( 'amsteam_template_loader_files', array(), $default_file );
			$templates[] = $default_file;

			if ( is_page_template() ) {
				$page_template = get_page_template_slug();
				if ( $page_template ) {
					$validated_file = validate_file( $page_template );
					if ( 0 === $validated_file ) {
						$templates[] = $page_template;
					}
				}
			}

			$queried = get_queried_object();
			if ( $queried instanceof WP_Term ) {
				$templates[] = 'taxonomy-' . $queried->taxonomy . '-' . $queried->slug . '.php';
				$templates[] = amsteam()->template_path() . 'taxonomy-' . $queried->taxonomy . '-' . $queried->slug . '.php';
				$templates[] = 'taxonomy-' . $queried->taxonomy . '.php';
				$templates[] = amsteam()->template_path() . 'taxonomy-' . $queried->taxonomy . '.php';
			}

			$templates[] = amsteam()->template_path() . $default_file;

			return array_unique( $templates );
		}
	}
}
