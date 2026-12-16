<?php
/**
 * HIB Quick FAQ settings and behavior.
 *
 * @package HIB_Essentials
 */

namespace HIB\Essentials\HibQuickFaq;

defined( 'ABSPATH' ) || exit;

/**
 * Group design values by preset without replacing user content.
 *
 * @return array Setting overrides keyed by design.
 */
function presets(): array {
	$palettes = array(
		'minimal'  => array( '#ffffff', '#203943', '#19695e', 0, 0, 14, true, 'plus', 'inherit' ),
		'classic'  => array( '#fffcf6', '#264653', '#1d7369', 10, 8, 18, true, 'arrow', 'inherit' ),
		'cards'    => array( '#f8fafc', '#243c4a', '#215c89', 16, 16, 22, false, 'arrow', 'sans' ),
		'retro'    => array( '#fff4d8', '#264653', '#9c3d26', 22, 14, 20, true, 'plus', 'serif' ),
		'outline'  => array( '#ffffff', '#254a52', '#167361', 12, 12, 16, true, 'arrow', 'inherit' ),
		'magazine' => array( '#fbf7f0', '#292b34', '#944027', 0, 0, 24, true, 'plus', 'serif' ),
		'compact'  => array( '#f3f8f6', '#234140', '#136053', 6, 4, 10, false, 'triangle', 'sans' ),
	);
	$tokens   = array( 'background', 'ink', 'accent', 'radius', 'gap', 'padding', 'lines', 'icon', 'font' );
	return array_map( static fn( $v ) => array_combine( $tokens, $v ), $palettes );
}

/**
 * Describe settings, validation rules, and translated defaults.
 *
 * @return array Field definitions keyed by setting name.
 */
function fields(): array {
	$interaction = __( 'Navigation', 'hib-quick-faq' );
	$appearance  = __( 'Appearance', 'hib-quick-faq' );
	$shortcode   = __( 'Shortcode', 'hib-quick-faq' );
	return array(
		'design'     => array(
			'type'    => 'select',
			'default' => 'classic',
			'label'   => __( 'Design', 'hib-quick-faq' ),
			'options' => array(
				'minimal'  => __( 'Minimal', 'hib-quick-faq' ),
				'classic'  => __( 'Classic', 'hib-quick-faq' ),
				'cards'    => __( 'Cards', 'hib-quick-faq' ),
				'retro'    => 'Retro',
				'outline'  => __( 'Outline', 'hib-quick-faq' ),
				'magazine' => __( 'Magazine', 'hib-quick-faq' ),
				'compact'  => __( 'Compact', 'hib-quick-faq' ),
			),
		),
		'title'      => array(
			'type'    => 'text',
			'default' => __( 'Frequently asked questions', 'hib-quick-faq' ),
			'label'   => __( 'Section heading', 'hib-quick-faq' ),
			'help'    => __( 'Use a distinct heading for each group. Leave empty to hide it.', 'hib-quick-faq' ),
		),
		'search'     => array(
			'type'    => 'checkbox',
			'default' => true,
			'group'   => $interaction,
			'label'   => __( 'Search questions and answers', 'hib-quick-faq' ),
		),
		'categories' => array(
			'type'    => 'checkbox',
			'default' => true,
			'group'   => $interaction,
			'label'   => __( 'Show category filter', 'hib-quick-faq' ),
		),
		'single'     => array(
			'type'    => 'checkbox',
			'default' => false,
			'group'   => $interaction,
			'label'   => __( 'Allow only one open answer', 'hib-quick-faq' ),
			'help'    => __( 'This disables Expand all.', 'hib-quick-faq' ),
		),
		'expand'     => array(
			'type'    => 'checkbox',
			'default' => true,
			'group'   => $interaction,
			'label'   => __( 'Show Expand all and Collapse all', 'hib-quick-faq' ),
		),
		'opened'     => array(
			'type'    => 'number',
			'default' => 0,
			'min'     => 0,
			'group'   => $interaction,
			'label'   => __( 'Initially open question', 'hib-quick-faq' ),
			'help'    => __( 'Enter 1 for the first question or 0 to start with all closed.', 'hib-quick-faq' ),
		),
		'numbering'  => array(
			'type'    => 'checkbox',
			'default' => false,
			'group'   => $interaction,
			'label'   => __( 'Number questions', 'hib-quick-faq' ),
		),
		'links'      => array(
			'type'    => 'checkbox',
			'default' => true,
			'group'   => $interaction,
			'label'   => __( 'Add direct links to answers', 'hib-quick-faq' ),
		),
		'icon'       => array(
			'type'    => 'select',
			'default' => 'arrow',
			'label'   => __( 'Icon', 'hib-quick-faq' ),
			'group'   => $appearance,
			'options' => array(
				'plus'     => __( 'Plus and minus', 'hib-quick-faq' ),
				'arrow'    => __( 'Chevron', 'hib-quick-faq' ),
				'triangle' => __( 'Triangle', 'hib-quick-faq' ),
			),
		),
		'background' => array(
			'type'    => 'color',
			'default' => '#fffcf6',
			'group'   => $appearance,
			'label'   => __( 'Background', 'hib-quick-faq' ),
		),
		'ink'        => array(
			'type'    => 'color',
			'default' => '#264653',
			'group'   => $appearance,
			'label'   => __( 'Text color', 'hib-quick-faq' ),
		),
		'accent'     => array(
			'type'    => 'color',
			'default' => '#1d7369',
			'group'   => $appearance,
			'label'   => __( 'Accent color', 'hib-quick-faq' ),
		),
		'font'       => array(
			'type'    => 'select',
			'default' => 'inherit',
			'label'   => __( 'Typeface', 'hib-quick-faq' ),
			'group'   => $appearance,
			'options' => array(
				'inherit' => __( 'Theme', 'hib-quick-faq' ),
				'serif'   => __( 'Serif', 'hib-quick-faq' ),
				'sans'    => __( 'Sans serif', 'hib-quick-faq' ),
			),
		),
		'size'       => array(
			'type'    => 'number',
			'default' => 17,
			'min'     => 14,
			'max'     => 40,
			'label'   => __( 'Font size (px)', 'hib-quick-faq' ),
			'group'   => $appearance,
		),
		'padding'    => array(
			'type'    => 'number',
			'default' => 18,
			'min'     => 6,
			'max'     => 48,
			'label'   => __( 'Inner spacing (px)', 'hib-quick-faq' ),
			'group'   => $appearance,
		),
		'gap'        => array(
			'type'    => 'number',
			'default' => 8,
			'min'     => 0,
			'max'     => 48,
			'label'   => __( 'Space between questions (px)', 'hib-quick-faq' ),
			'group'   => $appearance,
		),
		'lines'      => array(
			'type'    => 'checkbox',
			'default' => true,
			'label'   => __( 'Divider lines', 'hib-quick-faq' ),
			'group'   => $appearance,
		),
		'radius'     => array(
			'type'    => 'number',
			'default' => 10,
			'min'     => 0,
			'max'     => 64,
			'label'   => __( 'Corner radius (px)', 'hib-quick-faq' ),
			'group'   => $appearance,
		),
		'duration'   => array(
			'type'    => 'number',
			'default' => 200,
			'min'     => 0,
			'max'     => 1200,
			'step'    => 10,
			'label'   => __( 'Animation time (ms)', 'hib-quick-faq' ),
			'group'   => $appearance,
		),
		'items'      => array(
			'type'    => 'textarea',
			'default' => '',
			'label'   => __( 'Default questions for the shortcode', 'hib-quick-faq' ),
			'group'   => $shortcode,
			'help'    => __( 'One row per question in this format — Question | Answer | Category. Categories are optional. For rich answers use the block.', 'hib-quick-faq' ),
		),
		'source'     => array(
			'type'       => 'number',
			'default'    => 0,
			'min'        => 0,
			'label'      => __( 'Published post or page ID', 'hib-quick-faq' ),
			'block_only' => true,
		),
		'index'      => array(
			'type'       => 'number',
			'default'    => 1,
			'min'        => 1,
			'label'      => __( 'FAQ group number', 'hib-quick-faq' ),
			'block_only' => true,
		),
		'schema'     => array(
			'type'    => 'checkbox',
			'default' => false,
			'label'   => __( 'FAQPage structured data', 'hib-quick-faq' ),
			'group'   => $shortcode,
			'help'    => __( 'Enable only for original, visible answers with one accepted answer per question. Leave off if your SEO tool already includes them.', 'hib-quick-faq' ),
		),
	);
}

/**
 * Register child question blocks, translated editor labels, and optional structured data.
 */
function boot(): void {
	add_action(
		'init',
		static function () {
			register_block_type(
				'hib/quick-faq-item',
				array(
					'api_version'     => 3,
					'title'           => __( 'FAQ question', 'hib-quick-faq' ),
					'parent'          => array( BLOCK ),
					'attributes'      => array(
						'question'  => array( 'type' => 'string' ),
						'category'  => array( 'type' => 'string' ),
						'anchorKey' => array( 'type' => 'string' ),
					),
					'supports'        => array(
						'html'     => false,
						'reusable' => false,
					),
					'render_callback' => __NAMESPACE__ . '\\render_question',
				)
			);
		},
		10
	);
	add_action(
		'enqueue_block_editor_assets',
		static function () {
			wp_localize_script(
				SLUG . '-editor',
				'hibQuickFAQStrings',
				array(
					'question'   => __( 'Question', 'hib-quick-faq' ),
					'category'   => __( 'Category', 'hib-quick-faq' ),
					'anchor'     => __( 'Permanent link name', 'hib-quick-faq' ),
					'anchorHint' => __( 'Optional. Use letters and hyphens to keep the link stable when you rename the question.', 'hib-quick-faq' ),
					'add'        => __( 'Add question', 'hib-quick-faq' ),
					'editHint'   => __( 'Write answers with blocks. Move or duplicate questions using their block toolbar.', 'hib-quick-faq' ),
					'copy'       => __( 'Duplicate question', 'hib-quick-faq' ),
					'remove'     => __( 'Remove question', 'hib-quick-faq' ),
				)
			);
		},
		12
	);
	add_action( 'wp_footer', __NAMESPACE__ . '\\print_schema', 20 );
}

/** Only collect text for questions actually rendered by this plugin. */
function &question_data(): array {
	static $items = array();
	return $items;
}

/**
 * Collect eligible answers once per question for structured data.
 *
 * @return array Current page entries, returned by reference.
 */
function &schema_items(): array {
	static $items = array();
	return $items;
}

/**
 * Emit a single FAQPage data block for eligible answers on a singular page.
 */
function print_schema(): void {
	$items = &schema_items();
	if ( $items && is_singular() ) {
		$schema = array(
			'@context'   => 'https://schema.org',
			'@type'      => 'FAQPage',
			'mainEntity' => array_values( $items ),
		);
		wp_print_inline_script_tag(
			wp_json_encode( $schema, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_HEX_APOS ),
			array( 'type' => 'application/ld+json' )
		);
		$items = array();
	}
}

/**
 * Assign a unique anchor and record the rendered question for its parent.
 *
 * @param array  $attrs   Question, category, and optional anchor.
 * @param string $content Rendered answer blocks.
 *
 * @return string A native disclosure, or an empty string for an incomplete question.
 */
function render_question( array $attrs, string $content ): string {
	$question = sanitize_text_field( $attrs['question'] ?? '' );
	$category = sanitize_text_field( $attrs['category'] ?? '' );
	$answer   = wp_kses_post( trim( $content ) );
	if ( '' === $question || '' === $answer ) {
		return '';
	}
	$anchor = sanitize_title( $attrs['anchorKey'] ?? '' );
	$key    = $anchor ? $anchor : sanitize_title( $question );
	$key    = preg_replace( '/[^a-z0-9-]/', '', substr( $key, 0, 85 ) );
	$id     = 'hib-faq-' . ( $key ? $key : substr( md5( $question ), 0, 10 ) );
	$rows   = &question_data();
	$base   = $id;
	$i      = 2;
	while ( isset( $rows[ $id ] ) ) {
		$id = $base . '-' . $i;
		++$i;
	}
	$rows[ $id ] = array( $question, wp_strip_all_tags( $answer, true ), $category );
	$link        = __( 'Link to answer', 'hib-quick-faq' );
	return sprintf(
		'<details id="%1$s" class="hib-faq-question" data-category="%2$s"><summary><span class="hib-faq-icon" aria-hidden="true"></span><span class="hib-faq-text">%3$s</span></summary><div class="hib-faq-answer">%4$s<a class="hib-faq-link" href="#%1$s" aria-label="%5$s">%6$s</a></div></details>',
		esc_attr( $id ),
		esc_attr( $category ),
		esc_html( $question ),
		$answer,
		esc_attr( $link . ' — ' . $question ),
		esc_html( $link )
	);
}

/**
 * Reuse only public, top-level FAQ groups without executing arbitrary embedded blocks.
 *
 * @param int $source Source post or page ID.
 * @param int $index  One-based FAQ group number.
 *
 * @return string Rendered questions from the requested group.
 */
function source_questions( int $source, int $index ): string {
	$post = get_post( $source );
	if ( ! $post || ! in_array( $post->post_type, array( 'post', 'page' ), true ) || 'publish' !== $post->post_status
		|| ! is_post_publicly_viewable( $post ) || '' !== $post->post_password ) {
		return '';
	}
	foreach ( parse_blocks( $post->post_content ) as $group ) {
		if ( BLOCK !== $group['blockName'] || --$index ) {
			continue;
		}
		$html = '';
		foreach ( $group['innerBlocks'] as $item ) {
			if ( 'hib/quick-faq-item' === $item['blockName'] ) {
				$answer = preg_replace( '/<!--.*?-->/s', '', serialize_blocks( $item['innerBlocks'] ) );
				$attrs  = array_map( static fn( $a ) => is_string( $a ) ? $a : '', (array) $item['attrs'] );
				$html  .= render_question( $attrs, str_replace( '[', '&#91;', $answer ) );
			}
		}
		return $html;
	}
	return '';
}

/**
 * Render a FAQ group with controls for its actual questions.
 *
 * @param array  $s       Normalized settings.
 * @param bool   $preview Whether this is an editor or settings preview.
 * @param string $content Rendered inner blocks or article content.
 *
 * @return string HTML for the current context.
 */
function render( array $s, bool $preview = false, string $content = '' ): string {
	if ( $s['source'] ) {
		$content = source_questions( (int) $s['source'], (int) $s['index'] );
	} elseif ( '' === trim( $content ) ) {
		$rows = $s['items'];
		if ( '' === $rows && $preview ) {
			$rows = __( 'Where do we meet?|At the garden gate.|Arrival', 'hib-quick-faq' ) . "\n" .
				__( 'Do I need a ticket?|Show your invitation at the gate.|Tickets', 'hib-quick-faq' );
		}
		foreach ( explode( "\n", $rows ) as $row ) {
			$parts = array_map( 'trim', explode( '|', $row, 3 ) );
			if ( ! empty( $parts[0] ) && ! empty( $parts[1] ) ) {
				$content .= render_question(
					array(
						'question' => $parts[0],
						'category' => $parts[2] ?? '',
					),
					'<p>' . esc_html( $parts[1] ) . '</p>'
				);
			}
		}
	}
	$processor  = new \WP_HTML_Tag_Processor( $content );
	$group      = wp_unique_id( 'hib-faq-group-' );
	$categories = array();
	$rows       = question_data();
	$schema     = &schema_items();
	$count      = 0;
	while ( $processor->next_tag(
		array(
			'tag_name'   => 'DETAILS',
			'class_name' => 'hib-faq-question',
		)
	) ) {
		$ref = $processor->get_attribute( 'id' );
		if ( ! is_string( $ref ) || ! isset( $rows[ $ref ] ) ) {
			continue;
		}
		list( $question, $answer, $category ) = $rows[ $ref ];
		if ( '' !== $category ) {
			$categories[ $category ] = $category;
		}
		if ( $s['single'] ) {
			$processor->set_attribute( 'name', $group );
		}
		if ( ++$count === (int) $s['opened'] ) {
			$processor->set_attribute( 'open', true );
		}
		if ( ! $preview && $s['schema'] && '' !== $answer && is_singular() ) {
			$schema[ strtolower( $question ) ] ??= array(
				'@type'          => 'Question',
				'name'           => $question,
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text'  => html_entity_decode( $answer, ENT_QUOTES | ENT_HTML5, 'UTF-8' ),
				),
			);
		}
	}
	if ( ! $count ) {
		return '';
	}
	$style = sprintf(
		'--hf-paper:%s;--hf-ink:%s;--hf-accent:%s;--hf-size:%dpx;--hf-gap:%dpx;--hf-pad:%dpx;--hf-radius:%dpx;--hf-speed:%dms;--hf-line:%dpx',
		$s['background'],
		$s['ink'],
		$s['accent'],
		$s['size'],
		$s['gap'],
		$s['padding'],
		$s['radius'],
		$s['duration'],
		(int) $s['lines']
	);
	$label = '' !== $s['title'] ? $s['title'] : __( 'Frequently asked questions', 'hib-quick-faq' );
	ob_start();
	?>
	<section class="hib-quick-faq" id="<?php echo esc_attr( $group ); ?>" aria-label="<?php echo esc_attr( $label ); ?>"
		data-design="<?php echo esc_attr( $s['design'] ); ?>" data-icon="<?php echo esc_attr( $s['icon'] ); ?>"
		data-font="<?php echo esc_attr( $s['font'] ); ?>" data-numbers="<?php echo (int) $s['numbering']; ?>"
		data-links="<?php echo (int) $s['links']; ?>" style="<?php echo esc_attr( $style ); ?>">
		<?php if ( '' !== $s['title'] ) : ?>
			<h2><?php echo esc_html( $s['title'] ); ?></h2>
		<?php endif; ?>
		<div class="hib-faq-tools" hidden>
			<?php if ( $s['search'] || ( $s['categories'] && $categories ) ) : ?>
				<search aria-label="<?php echo esc_attr( $label ); ?>">
					<?php if ( $s['search'] ) : ?>
						<div><label for="<?php echo esc_attr( $group ); ?>-query"><?php echo esc_html( __( 'Search questions and answers', 'hib-quick-faq' ) ); ?></label>
						<input type="search" id="<?php echo esc_attr( $group ); ?>-query" autocomplete="off"></div>
					<?php endif; ?>
					<?php if ( $s['categories'] && $categories ) : ?>
						<div><label for="<?php echo esc_attr( $group ); ?>-category"><?php echo esc_html( __( 'Category', 'hib-quick-faq' ) ); ?></label>
						<select id="<?php echo esc_attr( $group ); ?>-category">
							<option value=""><?php echo esc_html( __( 'All categories', 'hib-quick-faq' ) ); ?></option>
							<?php foreach ( $categories as $cat ) : ?>
								<option value="<?php echo esc_attr( $cat ); ?>"><?php echo esc_html( $cat ); ?></option>
							<?php endforeach; ?>
						</select></div>
					<?php endif; ?>
				</search>
			<?php endif; ?>
			<?php if ( $s['expand'] ) : ?>
				<button type="button" class="hib-faq-all" data-open="<?php echo esc_attr( __( 'Expand all', 'hib-quick-faq' ) ); ?>" data-close="<?php echo esc_attr( __( 'Collapse all', 'hib-quick-faq' ) ); ?>" aria-expanded="false"><?php echo esc_html( __( 'Expand all', 'hib-quick-faq' ) ); ?></button>
			<?php endif; ?>
		</div>
		<div class="hib-faq-status" role="status" data-none="<?php echo esc_attr( __( 'No matching questions.', 'hib-quick-faq' ) ); ?>" data-count="<?php echo esc_attr( __( 'Questions found', 'hib-quick-faq' ) ); ?>"></div>
		<?php
		// WordPress 6.6 does not include the native accordion grouping attribute.
		$allowed                    = wp_kses_allowed_html( 'post' );
		$allowed['details']['name'] = true;
		echo wp_kses( $processor->get_updated_html(), $allowed );
		?>
	</section>
	<?php
	return ob_get_clean();
}
