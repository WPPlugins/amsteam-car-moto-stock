<?php
/**
 * Abstract base widget class for AMSteam Car & Moto Stock.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/includes/widgets
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Amsteam_Widget_Base' ) ) {

	/**
	 * Abstract class Amsteam_Widget_Base.
	 *
	 * @since 1.0.0
	 */
	abstract class Amsteam_Widget_Base extends WP_Widget {

		/**
		 * Widget settings schema.
		 *
		 * @var array
		 */
		protected $settings = array();

		/**
		 * Constructor.
		 *
		 * @param string $id_base         Base ID for the widget.
		 * @param string $name            Name for the widget displayed on the configuration page.
		 * @param array  $widget_options  Optional. Widget options.
		 * @param array  $control_options Optional. Widget control options.
		 */
		public function __construct( $id_base, $name, $widget_options = array(), $control_options = array() ) {
			parent::__construct( $id_base, $name, $widget_options, $control_options );

			$this->settings['visibility'] = array(
				'type'    => 'select',
				'std'     => 'all',
				'label'   => esc_html__( 'Visibility', 'amsteam-car-moto-stock' ),
				'options' => array(
					'all'        => esc_html__( 'Everywhere', 'amsteam-car-moto-stock' ),
					'car_only'   => esc_html__( 'Car Archives & Singles Only', 'amsteam-car-moto-stock' ),
					'single_car' => esc_html__( 'Single Car Page Only', 'amsteam-car-moto-stock' ),
				),
			);
		}

		/**
		 * Check if widget should be displayed on current page.
		 *
		 * @param array $instance Saved widget settings.
		 * @return bool
		 */
		protected function is_visible( $instance ) {
			$visibility = isset( $instance['visibility'] ) ? (string) $instance['visibility'] : 'all';

			if ( 'single_car' === $visibility ) {
				return is_singular( 'amsteam_car' );
			}

			if ( 'car_only' === $visibility ) {
				return is_singular( 'amsteam_car' ) || is_post_type_archive( 'amsteam_car' ) || is_tax( get_object_taxonomies( 'amsteam_car' ) );
			}

			return true;
		}

		/**
		 * Output widget opening wrapper and title.
		 *
		 * @param array $args     Widget display arguments.
		 * @param array $instance Saved widget settings.
		 * @return void
		 */
		protected function widget_start( $args, $instance ) {
			echo wp_kses_post( $args['before_widget'] );

			$raw_title = isset( $instance['title'] ) ? $instance['title'] : '';
			$title     = apply_filters( 'widget_title', $raw_title, $instance, $this->id_base );

			if ( '' !== (string) $title ) {
				echo wp_kses_post( $args['before_title'] ) . esc_html( $title ) . wp_kses_post( $args['after_title'] );
			}
		}

		/**
		 * Output widget closing wrapper.
		 *
		 * @param array $args Widget display arguments.
		 * @return void
		 */
		protected function widget_end( $args ) {
			echo wp_kses_post( $args['after_widget'] );
		}

		/**
		 * Render a widget template from templates/widgets/.
		 *
		 * @param string $template_name Template file name without path.
		 * @param array  $template_args Variables passed to template.
		 * @return void
		 */
		protected function render_template( $template_name, $template_args = array() ) {
			amsteam_get_template( 'widgets/' . ltrim( $template_name, '/' ), $template_args );
		}

		/**
		 * Updates a particular instance of a widget.
		 *
		 * @param array $new_instance New settings for this instance.
		 * @param array $old_instance Old settings for this instance.
		 * @return array
		 */
		public function update( $new_instance, $old_instance ) {
			$instance = $old_instance;

			if ( empty( $this->settings ) ) {
				return $instance;
			}

			foreach ( $this->settings as $key => $setting ) {
				$type = isset( $setting['type'] ) ? $setting['type'] : 'text';

				if ( 'number' === $type ) {
					$val = isset( $new_instance[ $key ] ) ? absint( $new_instance[ $key ] ) : 0;
					if ( isset( $setting['min'] ) && $val < (int) $setting['min'] ) {
						$val = (int) $setting['min'];
					}
					if ( isset( $setting['max'] ) && $val > (int) $setting['max'] ) {
						$val = (int) $setting['max'];
					}
					$instance[ $key ] = $val;
				} elseif ( 'checkbox' === $type ) {
					$instance[ $key ] = ! empty( $new_instance[ $key ] ) ? 1 : 0;
				} elseif ( 'select' === $type ) {
					$val              = isset( $new_instance[ $key ] ) ? sanitize_key( (string) $new_instance[ $key ] ) : '';
					$options          = isset( $setting['options'] ) && is_array( $setting['options'] ) ? $setting['options'] : array();
					$instance[ $key ] = isset( $options[ $val ] ) ? $val : (string) $setting['std'];
				} elseif ( 'multicheck' === $type ) {
					$raw_vals         = isset( $new_instance[ $key ] ) && is_array( $new_instance[ $key ] ) ? $new_instance[ $key ] : array();
					$options          = isset( $setting['options'] ) && is_array( $setting['options'] ) ? $setting['options'] : array();
					$clean_vals       = array_map( 'sanitize_key', $raw_vals );
					$instance[ $key ] = array_values( array_intersect( $clean_vals, array_keys( $options ) ) );
				} else {
					$instance[ $key ] = isset( $new_instance[ $key ] ) ? sanitize_text_field( wp_unslash( (string) $new_instance[ $key ] ) ) : '';
				}
			}

			return $instance;
		}

		/**
		 * Outputs the settings update form in admin.
		 *
		 * @param array $instance Current settings.
		 * @return void
		 */
		public function form( $instance ) {
			if ( empty( $this->settings ) ) {
				return;
			}

			foreach ( $this->settings as $key => $setting ) {
				$type  = isset( $setting['type'] ) ? $setting['type'] : 'text';
				$std   = isset( $setting['std'] ) ? $setting['std'] : '';
				$value = isset( $instance[ $key ] ) ? $instance[ $key ] : $std;
				$id    = $this->get_field_id( $key );
				$name  = $this->get_field_name( $key );
				$label = isset( $setting['label'] ) ? $setting['label'] : '';

				$this->render_form_field( $type, $id, $name, $label, $value, $setting );
			}
		}

		/**
		 * Render a single admin form field.
		 *
		 * @param string $type    Field type.
		 * @param string $id      HTML id attribute.
		 * @param string $name    HTML name attribute.
		 * @param string $label   Field label.
		 * @param mixed  $value   Current value.
		 * @param array  $setting Field configuration.
		 * @return void
		 */
		protected function render_form_field( $type, $id, $name, $label, $value, $setting ) {
			if ( 'checkbox' === $type ) :
				?>
				<p>
					<input class="checkbox" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" type="checkbox" value="1" <?php checked( 1, absint( $value ) ); ?> />
					<label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $label ); ?></label>
				</p>
				<?php
			elseif ( 'select' === $type ) :
				$options = isset( $setting['options'] ) && is_array( $setting['options'] ) ? $setting['options'] : array();
				?>
				<p>
					<label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $label ); ?></label>
					<select class="widefat" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>">
						<?php foreach ( $options as $opt_key => $opt_label ) : ?>
							<option value="<?php echo esc_attr( $opt_key ); ?>" <?php selected( (string) $value, (string) $opt_key ); ?>><?php echo esc_html( $opt_label ); ?></option>
						<?php endforeach; ?>
					</select>
				</p>
				<?php
			elseif ( 'multicheck' === $type ) :
				$options = isset( $setting['options'] ) && is_array( $setting['options'] ) ? $setting['options'] : array();
				$current = is_array( $value ) ? $value : array();
				?>
				<p>
					<strong><?php echo esc_html( $label ); ?></strong><br />
					<?php foreach ( $options as $opt_key => $opt_label ) : ?>
						<label class="amsteam-widget-multicheck-item">
							<input type="checkbox" name="<?php echo esc_attr( $name ); ?>[]" value="<?php echo esc_attr( $opt_key ); ?>" <?php checked( in_array( (string) $opt_key, $current, true ) ); ?> />
							<?php echo esc_html( $opt_label ); ?>
						</label>
					<?php endforeach; ?>
				</p>
				<?php
			elseif ( 'number' === $type ) :
				$min  = isset( $setting['min'] ) ? (int) $setting['min'] : 0;
				$max  = isset( $setting['max'] ) ? (int) $setting['max'] : 100;
				$step = isset( $setting['step'] ) ? (int) $setting['step'] : 1;
				?>
				<p>
					<label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $label ); ?></label>
					<input class="widefat" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" type="number" step="<?php echo esc_attr( (string) $step ); ?>" min="<?php echo esc_attr( (string) $min ); ?>" max="<?php echo esc_attr( (string) $max ); ?>" value="<?php echo esc_attr( (string) absint( $value ) ); ?>" />
				</p>
				<?php
			else :
				?>
				<p>
					<label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $label ); ?></label>
					<input class="widefat" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" type="text" value="<?php echo esc_attr( (string) $value ); ?>" />
				</p>
				<?php
			endif;
		}
	}
}
