<?php
/**
 * Blog GEO / AEO / E-E-A-T / Semantic SEO — An Nam Discovery.
 *
 * - FAQPage từ khối FAQ trong bài
 * - BreadcrumbList khớp hero
 * - Đồng bộ Organization / Person trong Rank Math JSON-LD
 * - Answer-first box (AEO) khi bài chưa có “Trả lời nhanh”
 * - Author trust box (E-E-A-T)
 *
 * Tắt từng phần bằng filter:
 * - annam_blog_faq_schema_enabled
 * - annam_blog_breadcrumb_schema_enabled
 * - annam_blog_answer_box_enabled
 * - annam_blog_author_box_enabled
 *
 * @package GeneratePress_Child
 */

defined( 'ABSPATH' ) || exit;

/**
 * Display name tác giả cho byline (tránh hiện username kỹ thuật).
 *
 * @param int|null $user_id User ID.
 * @return string
 */
function annam_blog_author_display_name( $user_id = null ) {
	$user_id = $user_id ? (int) $user_id : (int) get_the_author_meta( 'ID' );
	$name    = $user_id ? (string) get_the_author_meta( 'display_name', $user_id ) : '';
	$login   = $user_id ? (string) get_the_author_meta( 'user_login', $user_id ) : '';

	if ( '' === $name || 0 === strcasecmp( $name, $login ) || in_array( strtolower( $name ), array( 'admin', 'annamwp', 'administrator' ), true ) ) {
		$name = 'An Nam Discovery';
	}

	return apply_filters( 'annam_blog_author_display_name', $name, $user_id );
}

/**
 * Job title / mô tả ngắn cho Person schema + author box.
 *
 * @param int|null $user_id User ID.
 * @return array{jobTitle:string,description:string}
 */
function annam_blog_author_profile( $user_id = null ) {
	$user_id = $user_id ? (int) $user_id : (int) get_the_author_meta( 'ID' );
	$bio     = $user_id ? trim( (string) get_the_author_meta( 'description', $user_id ) ) : '';

	if ( '' === $bio ) {
		$bio = 'Biên tập viên An Nam Discovery — tổng hợp kinh nghiệm đặt vé Cabin VIP, limousine Hà Nội–Sapa và lịch trình tour thực tế từ đội ngũ tư vấn.';
	}

	$profile = array(
		'jobTitle'    => 'Biên tập viên du lịch — An Nam Discovery',
		'description' => $bio,
	);

	return apply_filters( 'annam_blog_author_profile', $profile, $user_id );
}

/**
 * Chuẩn hoá 1 cặp FAQ (bỏ rác / quá ngắn).
 *
 * @param string $question Question.
 * @param string $answer   Answer.
 * @return array{question:string,answer:string}|null
 */
function annam_blog_normalize_faq_pair( $question, $answer ) {
	$q = trim( wp_strip_all_tags( (string) $question ) );
	$a = trim( wp_strip_all_tags( (string) $answer ) );
	$a = preg_replace( '/^(Trả lời nhanh\s*:\s*)/iu', '', $a );
	$a = trim( (string) $a );
	$q = preg_replace( '/\s+/u', ' ', $q );
	$a = preg_replace( '/\s+/u', ' ', $a );

	if ( '' === $q || strlen( $a ) < 20 ) {
		return null;
	}
	if ( preg_match( '/^(FAQ|Câu hỏi thường gặp|Hỏi đáp|Câu hỏi nhanh)\b/iu', $q ) ) {
		return null;
	}

	return array(
		'question' => $q,
		'answer'   => $a,
	);
}

/**
 * Tách FAQ từ HTML nội dung bài (H2 FAQ + H3, strong Q&A, hoặc “Trả lời nhanh”).
 *
 * @param string $html Post content HTML.
 * @return array<int,array{question:string,answer:string}>
 */
function annam_blog_extract_faq_items_from_html( $html ) {
	$html = (string) $html;
	if ( '' === trim( $html ) ) {
		return array();
	}

	$items = array();
	$push  = static function ( $q, $a ) use ( &$items ) {
		$pair = annam_blog_normalize_faq_pair( $q, $a );
		if ( $pair ) {
			$items[] = $pair;
		}
	};

	$faq_h2 = '/<h2\b[^>]*>[\s\S]*?(?:\bFAQ\b|Câu hỏi thường gặp|Câu hỏi nhanh|Hỏi đáp|Giải đáp)[\s\S]*?<\/h2>/iu';

	// Pattern A: duyệt mọi H2 FAQ/Hỏi đáp (không chỉ cái đầu) + H3 hoặc strong Q&A.
	if ( preg_match_all( $faq_h2, $html, $all_h2, PREG_OFFSET_CAPTURE ) ) {
		foreach ( $all_h2[0] as $hm ) {
			$start = (int) $hm[1] + strlen( $hm[0] );
			$chunk = substr( $html, $start );
			if ( preg_match( '/<h2\b/i', $chunk, $nx, PREG_OFFSET_CAPTURE ) ) {
				$chunk = substr( $chunk, 0, (int) $nx[0][1] );
			}

			$section_items = array();
			$section_push  = static function ( $q, $a ) use ( &$section_items ) {
				$pair = annam_blog_normalize_faq_pair( $q, $a );
				if ( $pair ) {
					$section_items[] = $pair;
				}
			};

			if ( preg_match_all( '/<h3\b[^>]*>([\s\S]*?)<\/h3>([\s\S]*?)(?=<h3\b|$)/iu', $chunk, $matches, PREG_SET_ORDER ) ) {
				foreach ( $matches as $m ) {
					$section_push( $m[1], $m[2] );
				}
			}

			// Pattern A2: <p><strong>Q?</strong></p><p>A</p> hoặc Q+A cùng 1 <p>.
			if ( empty( $section_items ) ) {
				if ( preg_match_all( '/<p\b[^>]*>\s*<strong>([\s\S]*?)<\/strong>\s*<\/p>\s*<p\b[^>]*>([\s\S]*?)<\/p>/iu', $chunk, $pairs, PREG_SET_ORDER ) ) {
					foreach ( $pairs as $p ) {
						$q = trim( wp_strip_all_tags( $p[1] ) );
						if ( ! preg_match( '/\?\s*$/u', $q ) && ! preg_match( '/\b(không|sao|gì|nào|bao lâu|có nên)\b/iu', $q ) ) {
							continue;
						}
						$section_push( $q, $p[2] );
					}
				}
				if ( empty( $section_items ) && preg_match_all( '/<p\b[^>]*>\s*<strong>([\s\S]*?)<\/strong>\s*([\s\S]*?)<\/p>/iu', $chunk, $pairs, PREG_SET_ORDER ) ) {
					foreach ( $pairs as $p ) {
						$q = trim( wp_strip_all_tags( $p[1] ) );
						$a = trim( wp_strip_all_tags( $p[2] ) );
						if ( strlen( $a ) < 20 ) {
							continue;
						}
						if ( ! preg_match( '/\?\s*$/u', $q ) && ! preg_match( '/\b(không|sao|gì|nào|bao lâu|có nên)\b/iu', $q ) ) {
							continue;
						}
						$section_push( $q, $a );
					}
				}
			}

			if ( count( $section_items ) >= 1 ) {
				$items = $section_items;
				break;
			}
		}
	}

	// Pattern B: “Trả lời nhanh” sau H2/H3 — cả trong <p> hoặc <strong> trần.
	if ( empty( $items ) && preg_match_all( '/<(h2|h3)\b[^>]*>([\s\S]*?)<\/\1>([\s\S]*?)(?=<(?:h2|h3)\b|$)/iu', $html, $blocks, PREG_SET_ORDER ) ) {
		foreach ( $blocks as $b ) {
			$q = $b[2];
			$body = $b[3];
			if ( ! preg_match( '/Trả lời nhanh\s*:?/iu', $body ) ) {
				continue;
			}
			if ( preg_match( '/(?:<p\b[^>]*>\s*)?(?:<strong>)?\s*Trả lời nhanh\s*:?\s*(?:<\/strong>)?\s*([\s\S]*?)(?:<\/p>|<h2\b|<h3\b|$)/iu', $body, $am ) ) {
				$push( $q, $am[1] );
			}
		}
	}

	// Pattern C: cụm ≥3 H3 kết thúc bằng ? (FAQ box không có H2 FAQ).
	if ( empty( $items ) && preg_match_all( '/<h3\b[^>]*>([\s\S]*?)<\/h3>([\s\S]*?)(?=<h3\b|<h2\b|$)/iu', $html, $matches, PREG_SET_ORDER ) ) {
		$cluster = array();
		foreach ( $matches as $m ) {
			$q = trim( wp_strip_all_tags( $m[1] ) );
			if ( preg_match( '/\?\s*$/u', $q ) ) {
				$pair = annam_blog_normalize_faq_pair( $q, $m[2] );
				if ( $pair ) {
					$cluster[] = $pair;
				}
			} else {
				if ( count( $cluster ) >= 3 ) {
					$items = $cluster;
					break;
				}
				$cluster = array();
			}
		}
		if ( empty( $items ) && count( $cluster ) >= 3 ) {
			$items = $cluster;
		}
	}

	// Pattern D: toàn bài — <p><strong>Q?</strong></p><p>A</p> (≥3 cặp).
	if ( empty( $items ) && preg_match_all( '/<p\b[^>]*>\s*<strong>([\s\S]*?)<\/strong>\s*<\/p>\s*<p\b[^>]*>([\s\S]*?)<\/p>/iu', $html, $pairs, PREG_SET_ORDER ) ) {
		$tmp = array();
		foreach ( $pairs as $p ) {
			$q = trim( wp_strip_all_tags( $p[1] ) );
			if ( ! preg_match( '/\?\s*$/u', $q ) ) {
				continue;
			}
			$pair = annam_blog_normalize_faq_pair( $q, $p[2] );
			if ( $pair ) {
				$tmp[] = $pair;
			}
		}
		if ( count( $tmp ) >= 3 ) {
			$items = $tmp;
		}
	}

	$items = array_slice( $items, 0, 12 );

	return apply_filters( 'annam_blog_extracted_faq_items', $items, $html );
}

/**
 * FAQ items của bài hiện tại.
 *
 * @param int $post_id Post ID.
 * @return array<int,array{question:string,answer:string}>
 */
function annam_blog_get_post_faq_items( $post_id ) {
	$post_id = (int) $post_id;
	if ( $post_id < 1 ) {
		return array();
	}
	$raw = (string) get_post_field( 'post_content', $post_id );
	return annam_blog_extract_faq_items_from_html( $raw );
}

/**
 * Enrich Rank Math JSON-LD cho single post.
 *
 * @param array<string,mixed> $data   Fragments.
 * @param mixed               $jsonld JsonLD instance.
 * @return array<string,mixed>
 */
function annam_blog_geo_aeo_rank_math_json_ld( $data, $jsonld ) {
	if ( ! is_array( $data ) || ! is_singular( 'post' ) ) {
		return $data;
	}

	$post_id = get_queried_object_id();
	if ( $post_id < 1 ) {
		return $data;
	}

	$brand_name = 'An Nam Discovery';
	$brand_url  = function_exists( 'annam_schema_brand_url' ) ? annam_schema_brand_url() : trailingslashit( home_url( '/' ) );
	$logo_url   = function_exists( 'annam_schema_logo_url' ) ? annam_schema_logo_url() : '';
	$same_as    = function_exists( 'annam_seo_default_same_as_urls' ) ? annam_seo_default_same_as_urls() : array();

	// Organization / publisher: ép tên thương hiệu thật.
	foreach ( array( 'publisher', 'Organization' ) as $key ) {
		if ( empty( $data[ $key ] ) || ! is_array( $data[ $key ] ) ) {
			continue;
		}
		$node =& $data[ $key ];
		$types = isset( $node['@type'] ) ? (array) $node['@type'] : array();
		if ( ! in_array( 'Organization', $types, true ) && 'publisher' !== $key ) {
			continue;
		}
		$node['@type'] = 'Organization';
		$node['name']  = $brand_name;
		$node['url']   = $brand_url;
		if ( $logo_url ) {
			$node['logo'] = array(
				'@type' => 'ImageObject',
				'url'   => $logo_url,
			);
		}
		if ( ! empty( $same_as ) ) {
			$node['sameAs'] = array_values( array_unique( array_merge( isset( $node['sameAs'] ) && is_array( $node['sameAs'] ) ? $node['sameAs'] : array(), $same_as ) ) );
		}
		if ( empty( $node['telephone'] ) ) {
			$node['telephone'] = '+841908164';
		}
		if ( empty( $node['email'] ) ) {
			$node['email'] = 'annamdiscoveryvn@gmail.com';
		}
		unset( $node );
	}

	// Person / author.
	$author_name = annam_blog_author_display_name( (int) get_post_field( 'post_author', $post_id ) );
	$profile     = annam_blog_author_profile( (int) get_post_field( 'post_author', $post_id ) );
	foreach ( array( 'author', 'ProfilePage', 'Person' ) as $key ) {
		if ( empty( $data[ $key ] ) || ! is_array( $data[ $key ] ) ) {
			continue;
		}
		$node =& $data[ $key ];
		$types = isset( $node['@type'] ) ? (array) $node['@type'] : array();
		if ( ! in_array( 'Person', $types, true ) && 'author' !== $key ) {
			continue;
		}
		$node['@type']      = 'Person';
		$node['name']       = $author_name;
		$node['jobTitle']   = $profile['jobTitle'];
		$node['description'] = $profile['description'];
		$node['worksFor']   = array(
			'@type' => 'Organization',
			'name'  => $brand_name,
			'url'   => $brand_url,
		);
		$node['url'] = $brand_url;
		if ( ! empty( $same_as ) ) {
			$node['sameAs'] = $same_as;
		}
		unset( $node );
	}

	// BlogPosting speakable (AEO).
	if ( ! empty( $data['richSnippet'] ) && is_array( $data['richSnippet'] ) ) {
		$rs =& $data['richSnippet'];
		$types = isset( $rs['@type'] ) ? (array) $rs['@type'] : array();
		if ( in_array( 'BlogPosting', $types, true ) || in_array( 'Article', $types, true ) ) {
			if ( empty( $rs['speakable'] ) ) {
				$rs['speakable'] = array(
					'@type'       => 'SpeakableSpecification',
					'cssSelector' => array(
						'.annam-single-hero__title',
						'.annam-answer-box',
						'.annam-single-entry-content h2',
					),
				);
			}
			if ( empty( $rs['inLanguage'] ) ) {
				$rs['inLanguage'] = 'vi-VN';
			}
		}
		unset( $rs );
	}

	// BreadcrumbList khớp hero.
	if ( apply_filters( 'annam_blog_breadcrumb_schema_enabled', true ) && empty( $data['BreadcrumbList'] ) ) {
		$list_url = function_exists( 'annam_single_cam_nang_list_url' ) ? annam_single_cam_nang_list_url() : home_url( '/' );
		$data['BreadcrumbList'] = array(
			'@type'           => 'BreadcrumbList',
			'@id'             => get_permalink( $post_id ) . '#breadcrumb',
			'itemListElement' => array(
				array(
					'@type'    => 'ListItem',
					'position' => 1,
					'name'     => 'Trang chủ',
					'item'     => $brand_url,
				),
				array(
					'@type'    => 'ListItem',
					'position' => 2,
					'name'     => 'Cẩm nang du lịch',
					'item'     => $list_url,
				),
				array(
					'@type'    => 'ListItem',
					'position' => 3,
					'name'     => wp_strip_all_tags( get_the_title( $post_id ) ),
					'item'     => get_permalink( $post_id ),
				),
			),
		);
	}

	// FAQPage từ nội dung.
	if ( apply_filters( 'annam_blog_faq_schema_enabled', true ) && empty( $data['FAQPage'] ) ) {
		$faqs = annam_blog_get_post_faq_items( $post_id );
		if ( ! empty( $faqs ) ) {
			$entities = array();
			foreach ( $faqs as $faq ) {
				$entities[] = array(
					'@type'          => 'Question',
					'name'           => $faq['question'],
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => $faq['answer'],
					),
				);
			}
			$data['FAQPage'] = array(
				'@type'      => 'FAQPage',
				'@id'        => get_permalink( $post_id ) . '#faq',
				'isPartOf'   => array( '@id' => get_permalink( $post_id ) ),
				'mainEntity' => $entities,
			);
		}
	}

	return $data;
}
add_filter( 'rank_math/json_ld', 'annam_blog_geo_aeo_rank_math_json_ld', 35, 2 );

/**
 * Lấy câu trả lời ngắn để làm answer box (AEO).
 *
 * @param int $post_id Post ID.
 * @return string
 */
function annam_blog_get_answer_summary( $post_id ) {
	$post_id = (int) $post_id;
	$rm_desc = (string) get_post_meta( $post_id, 'rank_math_description', true );
	if ( '' !== trim( $rm_desc ) ) {
		return trim( wp_strip_all_tags( $rm_desc ) );
	}

	$excerpt = (string) get_the_excerpt( $post_id );
	if ( '' !== trim( $excerpt ) ) {
		return trim( wp_strip_all_tags( $excerpt ) );
	}

	$raw = wp_strip_all_tags( (string) get_post_field( 'post_content', $post_id ) );
	$raw = preg_replace( '/\s+/u', ' ', $raw );
	return trim( wp_html_excerpt( (string) $raw, 220, '…' ) );
}

/**
 * Markup answer-first box.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function annam_blog_get_answer_box_markup( $post_id ) {
	$summary = annam_blog_get_answer_summary( $post_id );
	if ( '' === $summary ) {
		return '';
	}

	ob_start();
	?>
	<aside class="annam-answer-box" aria-label="<?php echo esc_attr__( 'Trả lời nhanh', 'generatepress_child' ); ?>">
		<p class="annam-answer-box__label"><?php echo esc_html__( 'Trả lời nhanh', 'generatepress_child' ); ?></p>
		<p class="annam-answer-box__text"><?php echo esc_html( $summary ); ?></p>
	</aside>
	<?php
	return (string) ob_get_clean();
}

/**
 * Chèn answer box đầu nội dung nếu bài chưa có “Trả lời nhanh”.
 *
 * @param string $html Filtered content.
 * @return string
 */
function annam_blog_prepend_answer_box_to_content( $html ) {
	if ( ! apply_filters( 'annam_blog_answer_box_enabled', true ) ) {
		return $html;
	}
	if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() ) {
		return $html;
	}
	// content-single.php đã apply the_content thủ công — chỉ chạy khi filter bật qua helper riêng.
	return $html;
}

/**
 * Prepend answer box trong content-single (tránh double filter the_content toàn site).
 *
 * @param string $html Content HTML.
 * @param int    $post_id Post ID.
 * @return string
 */
function annam_blog_maybe_prepend_answer_box( $html, $post_id ) {
	if ( ! apply_filters( 'annam_blog_answer_box_enabled', true, $post_id ) ) {
		return $html;
	}
	$html = (string) $html;
	if ( preg_match( '/Trả lời nhanh/iu', substr( wp_strip_all_tags( $html ), 0, 500 ) ) ) {
		return $html;
	}
	if ( false !== strpos( $html, 'annam-answer-box' ) ) {
		return $html;
	}
	$box = annam_blog_get_answer_box_markup( (int) $post_id );
	if ( '' === $box ) {
		return $html;
	}
	return $box . $html;
}

/**
 * REST: backfill Rank Math description/title khi trống (AEO snippet).
 * POST /wp-json/annam/v1/seo-backfill  { "limit": 40 }
 * Chỉ user edit_posts.
 */
function annam_blog_seo_backfill_register_rest() {
	register_rest_route(
		'annam/v1',
		'/seo-backfill',
		array(
			'methods'             => 'POST',
			'permission_callback' => static function () {
				return current_user_can( 'edit_posts' );
			},
			'callback'            => 'annam_blog_seo_backfill_callback',
			'args'                => array(
				'limit' => array(
					'type'    => 'integer',
					'default' => 50,
					'minimum' => 1,
					'maximum' => 100,
				),
				'page'  => array(
					'type'    => 'integer',
					'default' => 1,
					'minimum' => 1,
					'maximum' => 50,
				),
			),
		)
	);
}
add_action( 'rest_api_init', 'annam_blog_seo_backfill_register_rest' );

/**
 * @param WP_REST_Request $request Request.
 * @return WP_REST_Response
 */
function annam_blog_seo_backfill_callback( WP_REST_Request $request ) {
	$limit = (int) $request->get_param( 'limit' );
	if ( $limit < 1 ) {
		$limit = 40;
	}

	$page = max( 1, (int) $request->get_param( 'page' ) );

	$q = new WP_Query(
		array(
			'post_type'              => 'post',
			'post_status'            => 'publish',
			'posts_per_page'         => $limit,
			'paged'                  => $page,
			'orderby'                => 'ID',
			'order'                  => 'ASC',
			'no_found_rows'          => false,
			'ignore_sticky_posts'    => true,
			'update_post_term_cache' => false,
		)
	);

	$updated = array();
	foreach ( $q->posts as $post ) {
		$id = (int) $post->ID;
		$desc = (string) get_post_meta( $id, 'rank_math_description', true );
		$title_meta = (string) get_post_meta( $id, 'rank_math_title', true );
		$focus = (string) get_post_meta( $id, 'rank_math_focus_keyword', true );
		$changed = array();

		if ( '' === trim( $desc ) ) {
			$summary = annam_blog_get_answer_summary( $id );
			$summary = preg_replace( '/\s+/u', ' ', $summary );
			$summary = trim( (string) $summary );
			if ( function_exists( 'mb_substr' ) ) {
				$summary = mb_substr( $summary, 0, 158 );
			} else {
				$summary = substr( $summary, 0, 158 );
			}
			if ( '' !== $summary ) {
				update_post_meta( $id, 'rank_math_description', $summary );
				$changed['description'] = $summary;
			}
		}

		if ( '' === trim( $title_meta ) ) {
			$t = wp_strip_all_tags( get_the_title( $id ) );
			if ( '' !== $t ) {
				update_post_meta( $id, 'rank_math_title', $t . ' | An Nam Discovery' );
				$changed['title'] = $t . ' | An Nam Discovery';
			}
		}

		if ( '' === trim( $focus ) ) {
			$t = wp_strip_all_tags( get_the_title( $id ) );
			// Lấy cụm ngắn làm focus (bỏ dấu hỏi đuôi).
			$fk = preg_replace( '/[?？].*$/u', '', $t );
			$fk = trim( (string) $fk );
			if ( function_exists( 'mb_substr' ) ) {
				$fk = mb_substr( $fk, 0, 60 );
			} else {
				$fk = substr( $fk, 0, 60 );
			}
			if ( '' !== $fk ) {
				update_post_meta( $id, 'rank_math_focus_keyword', $fk );
				$changed['focus_keyword'] = $fk;
			}
		}

		if ( ! empty( $changed ) ) {
			$updated[] = array(
				'id'      => $id,
				'slug'    => $post->post_name,
				'changed' => $changed,
			);
		}
	}

	return rest_ensure_response(
		array(
			'scanned'  => count( $q->posts ),
			'updated'  => count( $updated ),
			'page'     => $page,
			'max_pages'=> (int) $q->max_num_pages,
			'items'    => $updated,
		)
	);
}

/**
 * Render author trust box sau nội dung.
 */
function annam_blog_render_author_box() {
	if ( ! apply_filters( 'annam_blog_author_box_enabled', true ) ) {
		return;
	}
	if ( ! is_singular( 'post' ) ) {
		return;
	}

	$post_id     = get_the_ID();
	$author_id   = (int) get_post_field( 'post_author', $post_id );
	$author_name = annam_blog_author_display_name( $author_id );
	$profile     = annam_blog_author_profile( $author_id );
	$brand       = function_exists( 'annam_about_get_brand' ) ? annam_about_get_brand() : array();
	$about_url   = function_exists( 'annam_get_page_url_by_template' ) ? annam_get_page_url_by_template( 'page-template-gioi-thieu.php' ) : '';
	$contact_url = function_exists( 'annam_about_get_contact_url' ) ? annam_about_get_contact_url() : '';
	$license     = ! empty( $brand['license_number'] ) ? (string) $brand['license_number'] : '01-3006/2025/CDL-GVN-GP LHQT';
	$tax_id      = ! empty( $brand['tax_id'] ) ? (string) $brand['tax_id'] : '0111205475';

	get_template_part(
		'template-parts/single/single-author-box',
		null,
		array(
			'author_name' => $author_name,
			'job_title'   => $profile['jobTitle'],
			'description' => $profile['description'],
			'about_url'   => $about_url,
			'contact_url' => $contact_url,
			'license'     => $license,
			'tax_id'      => $tax_id,
		)
	);
}
