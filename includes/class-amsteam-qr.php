<?php
/**
 * Local vector SVG QR Code generator (ISO/IEC 18004, Byte mode, ECC Level L).
 *
 * Generates self-contained vector SVG QR codes without external API calls.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/includes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Amsteam_Qr' ) ) {

	/**
	 * Class Amsteam_Qr.
	 *
	 * @since 1.0.0
	 */
	class Amsteam_Qr {

		/**
		 * Total data codewords capacity (ECC Level L) for versions 1..10.
		 *
		 * @var array<int, int>
		 */
		private static $data_codewords = array(
			1  => 19,
			2  => 34,
			3  => 55,
			4  => 80,
			5  => 108,
			6  => 136,
			7  => 156,
			8  => 194,
			9  => 232,
			10 => 274,
		);

		/**
		 * Error correction codewords per block (ECC Level L) for versions 1..10.
		 *
		 * @var array<int, int>
		 */
		private static $ec_codewords_per_block = array(
			1  => 7,
			2  => 10,
			3  => 15,
			4  => 20,
			5  => 26,
			6  => 18,
			7  => 20,
			8  => 24,
			9  => 30,
			10 => 18,
		);

		/**
		 * Number of error correction blocks (ECC Level L) for versions 1..10.
		 *
		 * @var array<int, int>
		 */
		private static $num_blocks = array(
			1  => 1,
			2  => 1,
			3  => 1,
			4  => 1,
			5  => 1,
			6  => 2,
			7  => 2,
			8  => 2,
			9  => 2,
			10 => 4,
		);

		/**
		 * Alignment pattern center positions for versions 2..10.
		 *
		 * @var array<int, int[]>
		 */
		private static $alignment_patterns = array(
			1  => array(),
			2  => array( 6, 18 ),
			3  => array( 6, 22 ),
			4  => array( 6, 26 ),
			5  => array( 6, 30 ),
			6  => array( 6, 34 ),
			7  => array( 6, 22, 38 ),
			8  => array( 6, 24, 42 ),
			9  => array( 6, 26, 46 ),
			10 => array( 6, 28, 50 ),
		);

		/**
		 * Version information bit patterns for versions 7..10.
		 *
		 * @var array<int, int>
		 */
		private static $version_bits = array(
			7  => 0x07c94,
			8  => 0x085bc,
			9  => 0x09a99,
			10 => 0x0a4d3,
		);

		/**
		 * Format information bit patterns (ECC Level L, mask 0..7).
		 *
		 * @var array<int, int>
		 */
		private static $format_bits = array(
			0 => 0x77c4,
			1 => 0x72f3,
			2 => 0x7daa,
			3 => 0x789d,
			4 => 0x662f,
			5 => 0x6318,
			6 => 0x6c41,
			7 => 0x6976,
		);

		/**
		 * Generate an SVG data URI for the given text/URL.
		 *
		 * @since  1.0.0
		 * @param  string $text   Input string (e.g. permalink).
		 * @param  int    $margin Quiet zone margin in modules.
		 * @return string
		 */
		public static function get_data_uri( $text, $margin = 2 ) {
			$svg = self::render_svg( $text, $margin );
			if ( '' === $svg ) {
				return '';
			}

			return 'data:image/svg+xml;charset=UTF-8,' . rawurlencode( $svg );
		}

		/**
		 * Render a crisp vector SVG string for the given text/URL.
		 *
		 * @since  1.0.0
		 * @param  string $text   Input string.
		 * @param  int    $margin Quiet zone margin in modules.
		 * @return string
		 */
		public static function render_svg( $text, $margin = 2 ) {
			$text   = (string) $text;
			$margin = max( 0, absint( $margin ) );

			if ( '' === $text ) {
				return '';
			}

			$matrix = self::encode_matrix( $text );
			if ( empty( $matrix ) ) {
				return '';
			}

			$count = count( $matrix );
			$total = $count + ( $margin * 2 );
			$paths = array();

			for ( $y = 0; $y < $count; $y++ ) {
				$x = 0;
				while ( $x < $count ) {
					if ( 1 === $matrix[ $y ][ $x ] ) {
						$run = 1;
						while ( ( $x + $run ) < $count && 1 === $matrix[ $y ][ $x + $run ] ) {
							++$run;
						}
						$px      = $x + $margin;
						$py      = $y + $margin;
						$paths[] = 'M' . $px . ',' . $py . 'h' . $run . 'v1h-' . $run . 'z';
						$x      += $run;
					} else {
						++$x;
					}
				}
			}

			$svg  = '<svg xmlns="http://w3.org" viewBox="0 0 ' . $total . ' ' . $total . '" shape-rendering="crispEdges">';
			$svg .= '<rect width="' . $total . '" height="' . $total . '" fill="#ffffff"/>';
			if ( ! empty( $paths ) ) {
				$svg .= '<path fill="#000000" d="' . implode( '', $paths ) . '"/>';
			}
			$svg .= '</svg>';

			return $svg;
		}

		/**
		 * Encode UTF-8 string into a 2D QR module matrix (0 = light, 1 = dark).
		 *
		 * @param  string $text Input string.
		 * @return array<int, int[]>
		 */
		private static function encode_matrix( $text ) {
			$bytes = unpack( 'C*', $text );
			$bytes = is_array( $bytes ) ? array_values( $bytes ) : array();
			$len   = count( $bytes );

			$version = 0;
			foreach ( self::$data_codewords as $ver => $cap ) {
				$header_bytes = $ver >= 10 ? 3 : 2;
				if ( ( $len + $header_bytes ) <= $cap ) {
					$version = $ver;
					break;
				}
			}

			if ( 0 === $version ) {
				$bytes   = array_slice( $bytes, 0, 271 );
				$len     = count( $bytes );
				$version = 10;
			}

			$data_cw   = self::build_data_codewords( $bytes, $version );
			$final_cw  = self::interleave_blocks( $data_cw, $version );
			$data_bits = self::codewords_to_bits( $final_cw, $version );

			$size        = ( $version * 4 ) + 17;
			$modules     = array_fill( 0, $size, array_fill( 0, $size, 0 ) );
			$is_function = array_fill( 0, $size, array_fill( 0, $size, false ) );

			self::place_function_patterns( $modules, $is_function, $version, $size );
			self::place_data_bits( $modules, $is_function, $data_bits, $size );

			$best_mask  = 0;
			$best_score = PHP_INT_MAX;
			$best_grid  = array();

			for ( $mask = 0; $mask < 8; $mask++ ) {
				$candidate = self::apply_mask( $modules, $is_function, $mask, $size );
				self::place_format_bits( $candidate, $mask, $size );
				$score = self::evaluate_penalty( $candidate, $size );
				if ( $score < $best_score ) {
					$best_score = $score;
					$best_mask  = $mask;
					$best_grid  = $candidate;
				}
			}

			unset( $best_mask );

			return $best_grid;
		}

		/**
		 * Build padded data codewords in Byte mode.
		 *
		 * @param  int[] $bytes   Byte array.
		 * @param  int   $version QR version (1..10).
		 * @return int[]
		 */
		private static function build_data_codewords( $bytes, $version ) {
			$capacity = self::$data_codewords[ $version ];
			$bits     = array();

			// Mode indicator: Byte mode (0100).
			self::append_bits( $bits, 0x4, 4 );

			// Character count indicator (8 bits for v1..9, 16 bits for v10+).
			$count_bits = $version >= 10 ? 16 : 8;
			self::append_bits( $bits, count( $bytes ), $count_bits );

			foreach ( $bytes as $b ) {
				self::append_bits( $bits, $b, 8 );
			}

			$max_bits  = $capacity * 8;
			$bit_count = count( $bits );
			$term_len  = min( 4, $max_bits - $bit_count );
			self::append_bits( $bits, 0, $term_len );

			$bit_count = count( $bits );
			while ( 0 !== ( $bit_count % 8 ) ) {
				$bits[] = 0;
				++$bit_count;
			}

			$codewords = array();
			for ( $i = 0; $i < $bit_count; $i += 8 ) {
				$val = 0;
				for ( $j = 0; $j < 8; $j++ ) {
					$val = ( $val << 1 ) | $bits[ $i + $j ];
				}
				$codewords[] = $val;
			}

			$pad_bytes = array( 0xEC, 0x11 );
			$pad_idx   = 0;
			$cw_count  = count( $codewords );
			while ( $cw_count < $capacity ) {
				$codewords[] = $pad_bytes[ $pad_idx % 2 ];
				++$pad_idx;
				++$cw_count;
			}

			return $codewords;
		}

		/**
		 * Append integer bits MSB-first into bit array.
		 *
		 * @param  int[] $bits   Target bit array.
		 * @param  int   $val    Integer value.
		 * @param  int   $length Number of bits.
		 * @return void
		 */
		private static function append_bits( &$bits, $val, $length ) {
			for ( $i = $length - 1; $i >= 0; $i-- ) {
				$bits[] = ( $val >> $i ) & 1;
			}
		}

		/**
		 * Split data into RS blocks, compute EC codewords, and interleave.
		 *
		 * @param  int[] $data_cw Data codewords.
		 * @param  int   $version QR version.
		 * @return int[]
		 */
		private static function interleave_blocks( $data_cw, $version ) {
			$num_blocks   = self::$num_blocks[ $version ];
			$ec_per_block = self::$ec_codewords_per_block[ $version ];
			$total_data   = count( $data_cw );
			$short_len    = (int) floor( $total_data / $num_blocks );
			$long_blocks  = $total_data % $num_blocks;
			$short_blocks = $num_blocks - $long_blocks;

			$divisor     = self::rs_divisor( $ec_per_block );
			$data_blocks = array();
			$ec_blocks   = array();
			$offset      = 0;

			for ( $b = 0; $b < $num_blocks; $b++ ) {
				$blk_len       = $short_len + ( $b >= $short_blocks ? 1 : 0 );
				$slice         = array_slice( $data_cw, $offset, $blk_len );
				$offset       += $blk_len;
				$data_blocks[] = $slice;
				$ec_blocks[]   = self::rs_remainder( $slice, $divisor );
			}

			$result  = array();
			$max_len = $short_len + ( $long_blocks > 0 ? 1 : 0 );

			for ( $i = 0; $i < $max_len; $i++ ) {
				for ( $b = 0; $b < $num_blocks; $b++ ) {
					if ( isset( $data_blocks[ $b ][ $i ] ) ) {
						$result[] = $data_blocks[ $b ][ $i ];
					}
				}
			}

			for ( $i = 0; $i < $ec_per_block; $i++ ) {
				for ( $b = 0; $b < $num_blocks; $b++ ) {
					$result[] = $ec_blocks[ $b ][ $i ];
				}
			}

			return $result;
		}

		/**
		 * Convert final codewords into a flat bit stream with remainder bits.
		 *
		 * @param  int[] $codewords Interleaved codewords.
		 * @param  int   $version   QR version.
		 * @return int[]
		 */
		private static function codewords_to_bits( $codewords, $version ) {
			$bits = array();
			foreach ( $codewords as $cw ) {
				self::append_bits( $bits, $cw, 8 );
			}

			// Versions 2..6 require 7 remainder bits; versions 1 and 7..10 require 0.
			$rem = ( $version >= 2 && $version <= 6 ) ? 7 : 0;
			for ( $i = 0; $i < $rem; $i++ ) {
				$bits[] = 0;
			}

			return $bits;
		}

		/**
		 * Compute Reed-Solomon generator polynomial coefficients in GF(256).
		 *
		 * @param  int $degree Number of EC codewords.
		 * @return int[]
		 */
		private static function rs_divisor( $degree ) {
			$result                = array_fill( 0, $degree, 0 );
			$result[ $degree - 1 ] = 1;
			$root                  = 1;

			for ( $i = 0; $i < $degree; $i++ ) {
				for ( $j = 0; $j < $degree; $j++ ) {
					$result[ $j ] = self::gf_multiply( $result[ $j ], $root );
					if ( ( $j + 1 ) < $degree ) {
						$result[ $j ] ^= $result[ $j + 1 ];
					}
				}
				$root = self::gf_multiply( $root, 0x02 );
			}

			return $result;
		}

		/**
		 * Compute Reed-Solomon remainder for a data block.
		 *
		 * @param  int[] $data    Data bytes.
		 * @param  int[] $divisor Generator polynomial.
		 * @return int[]
		 */
		private static function rs_remainder( $data, $divisor ) {
			$degree    = count( $divisor );
			$remainder = array_fill( 0, $degree, 0 );

			foreach ( $data as $byte ) {
				$factor      = $byte ^ array_shift( $remainder );
				$remainder[] = 0;
				for ( $i = 0; $i < $degree; $i++ ) {
					$remainder[ $i ] ^= self::gf_multiply( $divisor[ $i ], $factor );
				}
			}

			return $remainder;
		}

		/**
		 * Multiply two bytes in GF(256) modulo 0x11D.
		 *
		 * @param  int $x First byte.
		 * @param  int $y Second byte.
		 * @return int
		 */
		private static function gf_multiply( $x, $y ) {
			$z = 0;
			for ( $i = 7; $i >= 0; $i-- ) {
				$z  = ( $z << 1 ) ^ ( ( $z >> 7 ) * 0x11D );
				$z ^= ( ( $y >> $i ) & 1 ) * $x;
			}
			return $z;
		}

		/**
		 * Draw finder, separator, timing, alignment, dark module, format/version placeholders.
		 *
		 * @param  array<int, int[]>  $modules     Module grid.
		 * @param  array<int, bool[]> $is_function Function module mask.
		 * @param  int                $version     QR version.
		 * @param  int                $size        Grid dimension.
		 * @return void
		 */
		private static function place_function_patterns( &$modules, &$is_function, $version, $size ) {
			// Timing patterns.
			for ( $i = 0; $i < $size; $i++ ) {
				$bit = ( 0 === ( $i % 2 ) ) ? 1 : 0;
				self::set_function_module( $modules, $is_function, 6, $i, $bit );
				self::set_function_module( $modules, $is_function, $i, 6, $bit );
			}

			// Finder patterns + separators.
			self::draw_finder( $modules, $is_function, 3, 3, $size );
			self::draw_finder( $modules, $is_function, $size - 4, 3, $size );
			self::draw_finder( $modules, $is_function, 3, $size - 4, $size );

			// Alignment patterns.
			$centers = self::$alignment_patterns[ $version ];
			$num_c   = count( $centers );
			for ( $i = 0; $i < $num_c; $i++ ) {
				for ( $j = 0; $j < $num_c; $j++ ) {
					$is_tl = ( 0 === $i && 0 === $j );
					$is_tr = ( 0 === $i && ( $num_c - 1 ) === $j );
					$is_bl = ( ( $num_c - 1 ) === $i && 0 === $j );
					if ( $is_tl || $is_tr || $is_bl ) {
						continue;
					}
					self::draw_alignment( $modules, $is_function, $centers[ $i ], $centers[ $j ] );
				}
			}

			// Reserve format info areas.
			for ( $i = 0; $i < 9; $i++ ) {
				if ( 6 !== $i ) {
					self::set_function_module( $modules, $is_function, 8, $i, 0 );
					self::set_function_module( $modules, $is_function, $i, 8, 0 );
				}
			}
			for ( $i = 0; $i < 8; $i++ ) {
				self::set_function_module( $modules, $is_function, $size - 1 - $i, 8, 0 );
				self::set_function_module( $modules, $is_function, 8, $size - 1 - $i, 0 );
			}

			// Always-dark module.
			self::set_function_module( $modules, $is_function, 8, $size - 8, 1 );

			// Version info for v7..10.
			if ( isset( self::$version_bits[ $version ] ) ) {
				$vbits = self::$version_bits[ $version ];
				for ( $i = 0; $i < 18; $i++ ) {
					$bit = ( $vbits >> $i ) & 1;
					$a   = $size - 11 + ( $i % 3 );
					$b   = (int) floor( $i / 3 );
					self::set_function_module( $modules, $is_function, $a, $b, $bit );
					self::set_function_module( $modules, $is_function, $b, $a, $bit );
				}
			}
		}

		/**
		 * Set a function module and mark it protected from data/masking.
		 *
		 * @param  array<int, int[]>  $modules     Module grid.
		 * @param  array<int, bool[]> $is_function Function mask.
		 * @param  int                $x           Column.
		 * @param  int                $y           Row.
		 * @param  int                $val         Module value (0 or 1).
		 * @return void
		 */
		private static function set_function_module( &$modules, &$is_function, $x, $y, $val ) {
			$modules[ $y ][ $x ]     = $val;
			$is_function[ $y ][ $x ] = true;
		}

		/**
		 * Draw 7x7 finder pattern with 1-module white border.
		 *
		 * @param  array<int, int[]>  $modules     Module grid.
		 * @param  array<int, bool[]> $is_function Function mask.
		 * @param  int                $cx          Center X.
		 * @param  int                $cy          Center Y.
		 * @param  int                $size        Grid size.
		 * @return void
		 */
		private static function draw_finder( &$modules, &$is_function, $cx, $cy, $size ) {
			for ( $dy = -4; $dy <= 4; $dy++ ) {
				for ( $dx = -4; $dx <= 4; $dx++ ) {
					$xx = $cx + $dx;
					$yy = $cy + $dy;
					if ( $xx >= 0 && $xx < $size && $yy >= 0 && $yy < $size ) {
						$dist = max( abs( $dx ), abs( $dy ) );
						$bit  = ( 2 !== $dist && 4 !== $dist ) ? 1 : 0;
						self::set_function_module( $modules, $is_function, $xx, $yy, $bit );
					}
				}
			}
		}

		/**
		 * Draw 5x5 alignment pattern.
		 *
		 * @param  array<int, int[]>  $modules     Module grid.
		 * @param  array<int, bool[]> $is_function Function mask.
		 * @param  int                $cx          Center X.
		 * @param  int                $cy          Center Y.
		 * @return void
		 */
		private static function draw_alignment( &$modules, &$is_function, $cx, $cy ) {
			for ( $dy = -2; $dy <= 2; $dy++ ) {
				for ( $dx = -2; $dx <= 2; $dx++ ) {
					$dist = max( abs( $dx ), abs( $dy ) );
					$bit  = ( 1 !== $dist ) ? 1 : 0;
					self::set_function_module( $modules, $is_function, $cx + $dx, $cy + $dy, $bit );
				}
			}
		}

		/**
		 * Zig-zag place encoded bits into non-function modules.
		 *
		 * @param  array<int, int[]>  $modules     Module grid.
		 * @param  array<int, bool[]> $is_function Function mask.
		 * @param  int[]              $bits        Encoded bit stream.
		 * @param  int                $size        Grid size.
		 * @return void
		 */
		private static function place_data_bits( &$modules, $is_function, $bits, $size ) {
			$bit_idx   = 0;
			$bit_total = count( $bits );
			$upward    = true;

			for ( $right = $size - 1; $right >= 1; $right -= 2 ) {
				if ( 6 === $right ) {
					$right = 5;
				}
				for ( $vert = 0; $vert < $size; $vert++ ) {
					$y = $upward ? ( $size - 1 - $vert ) : $vert;
					for ( $j = 0; $j < 2; $j++ ) {
						$x = $right - $j;
						if ( ! $is_function[ $y ][ $x ] && $bit_idx < $bit_total ) {
							$modules[ $y ][ $x ] = $bits[ $bit_idx ];
							++$bit_idx;
						}
					}
				}
				$upward = ! $upward;
			}
		}

		/**
		 * Apply one of the 8 standard QR data masks to non-function modules.
		 *
		 * @param  array<int, int[]>  $modules     Base module grid.
		 * @param  array<int, bool[]> $is_function Function mask.
		 * @param  int                $mask        Mask pattern (0..7).
		 * @param  int                $size        Grid size.
		 * @return array<int, int[]>
		 */
		private static function apply_mask( $modules, $is_function, $mask, $size ) {
			$out = $modules;
			for ( $y = 0; $y < $size; $y++ ) {
				for ( $x = 0; $x < $size; $x++ ) {
					if ( $is_function[ $y ][ $x ] ) {
						continue;
					}
					$invert = false;
					switch ( $mask ) {
						case 0:
							$invert = 0 === ( ( $x + $y ) % 2 );
							break;
						case 1:
							$invert = 0 === ( $y % 2 );
							break;
						case 2:
							$invert = 0 === ( $x % 3 );
							break;
						case 3:
							$invert = 0 === ( ( $x + $y ) % 3 );
							break;
						case 4:
							$invert = 0 === ( ( (int) floor( $y / 2 ) + (int) floor( $x / 3 ) ) % 2 );
							break;
						case 5:
							$invert = 0 === ( ( ( $x * $y ) % 2 ) + ( ( $x * $y ) % 3 ) );
							break;
						case 6:
							$invert = 0 === ( ( ( ( $x * $y ) % 2 ) + ( ( $x * $y ) % 3 ) ) % 2 );
							break;
						case 7:
							$invert = 0 === ( ( ( ( $x + $y ) % 2 ) + ( ( $x * $y ) % 3 ) ) % 2 );
							break;
					}
					if ( $invert ) {
						$out[ $y ][ $x ] ^= 1;
					}
				}
			}
			return $out;
		}

		/**
		 * Write 15-bit format information around finder patterns.
		 *
		 * @param  array<int, int[]> $modules Module grid.
		 * @param  int               $mask    Mask pattern (0..7).
		 * @param  int               $size    Grid size.
		 * @return void
		 */
		private static function place_format_bits( &$modules, $mask, $size ) {
			$data = self::$format_bits[ $mask ];

			for ( $i = 0; $i <= 5; $i++ ) {
				$modules[ $i ][8] = ( $data >> $i ) & 1;
			}
			$modules[7][8] = ( $data >> 6 ) & 1;
			$modules[8][8] = ( $data >> 7 ) & 1;
			$modules[8][7] = ( $data >> 8 ) & 1;
			for ( $i = 9; $i < 15; $i++ ) {
				$modules[8][ 14 - $i ] = ( $data >> $i ) & 1;
			}

			for ( $i = 0; $i < 8; $i++ ) {
				$modules[8][ $size - 1 - $i ] = ( $data >> $i ) & 1;
			}
			for ( $i = 8; $i < 15; $i++ ) {
				$modules[ $size - 15 + $i ][8] = ( $data >> $i ) & 1;
			}
		}

		/**
		 * Calculate ISO/IEC 18004 mask penalty score.
		 *
		 * @param  array<int, int[]> $modules Module grid.
		 * @param  int               $size    Grid size.
		 * @return int
		 */
		private static function evaluate_penalty( $modules, $size ) {
			$penalty = 0;

			// Rule 1: 5+ consecutive same-color modules in rows and columns.
			for ( $y = 0; $y < $size; $y++ ) {
				$run_color = $modules[ $y ][0];
				$run_len   = 1;
				for ( $x = 1; $x < $size; $x++ ) {
					if ( $modules[ $y ][ $x ] === $run_color ) {
						++$run_len;
					} else {
						if ( $run_len >= 5 ) {
							$penalty += 3 + ( $run_len - 5 );
						}
						$run_color = $modules[ $y ][ $x ];
						$run_len   = 1;
					}
				}
				if ( $run_len >= 5 ) {
					$penalty += 3 + ( $run_len - 5 );
				}
			}

			for ( $x = 0; $x < $size; $x++ ) {
				$run_color = $modules[0][ $x ];
				$run_len   = 1;
				for ( $y = 1; $y < $size; $y++ ) {
					if ( $modules[ $y ][ $x ] === $run_color ) {
						++$run_len;
					} else {
						if ( $run_len >= 5 ) {
							$penalty += 3 + ( $run_len - 5 );
						}
						$run_color = $modules[ $y ][ $x ];
						$run_len   = 1;
					}
				}
				if ( $run_len >= 5 ) {
					$penalty += 3 + ( $run_len - 5 );
				}
			}

			// Rule 2: 2x2 blocks of same color.
			for ( $y = 0; $y < ( $size - 1 ); $y++ ) {
				for ( $x = 0; $x < ( $size - 1 ); $x++ ) {
					$c = $modules[ $y ][ $x ];
					if ( $c === $modules[ $y ][ $x + 1 ] && $c === $modules[ $y + 1 ][ $x ] && $c === $modules[ $y + 1 ][ $x + 1 ] ) {
						$penalty += 3;
					}
				}
			}

			// Rule 4: Balance of dark modules.
			$dark = 0;
			for ( $y = 0; $y < $size; $y++ ) {
				for ( $x = 0; $x < $size; $x++ ) {
					if ( 1 === $modules[ $y ][ $x ] ) {
						++$dark;
					}
				}
			}
			$total    = $size * $size;
			$k        = (int) floor( abs( ( $dark * 20 ) - ( $total * 10 ) ) / $total );
			$penalty += $k * 10;

			return $penalty;
		}
	}
}
