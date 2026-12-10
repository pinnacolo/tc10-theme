<?php
/**
 * Homepage.
 *
 * Content comes from the fields of the page set as homepage (Settings → Reading).
 *
 * @package tc10
 */

defined( 'ABSPATH' ) || exit;

get_header();

$tc10_id    = get_the_ID();
$tc10_args  = tc10_field( 'why_arguments' );
$tc10_args  = is_array( $tc10_args ) ? $tc10_args : array();
$tc10_n     = count( $tc10_args );
$tc10_caps  = tc10_field( 'capabilities' );
$tc10_caps  = is_array( $tc10_caps ) ? $tc10_caps : array();
$tc10_link  = tc10_field( 'hero_link' );
$tc10_title = tc10_field( 'hero_title' );
?>

<section class="section hero" aria-labelledby="hero-title">
	<div class="container">
		<?php if ( tc10_field( 'hero_eyebrow' ) ) : ?>
			<p class="eyebrow"><?php echo esc_html( tc10_field( 'hero_eyebrow' ) ); ?></p>
		<?php endif; ?>
		<h1 class="display hero__title" id="hero-title"><?php echo $tc10_title ? wp_kses( $tc10_title, array( 'br' => array() ) ) : esc_html( get_the_title() ); ?></h1>
		<div class="hero__row">
			<?php if ( tc10_field( 'hero_intro' ) ) : ?>
				<p class="lead hero__intro"><?php echo esc_html( tc10_field( 'hero_intro' ) ); ?></p>
			<?php endif; ?>
			<?php if ( is_array( $tc10_link ) && ! empty( $tc10_link['url'] ) ) : ?>
				<a class="text-link" href="<?php echo esc_url( $tc10_link['url'] ); ?>"<?php echo ! empty( $tc10_link['target'] ) ? ' target="' . esc_attr( $tc10_link['target'] ) . '" rel="noopener"' : ''; ?>><?php echo esc_html( $tc10_link['title'] ? $tc10_link['title'] : __( 'View our work', 'tc10' ) ); ?> <span class="arrow" aria-hidden="true">→</span></a>
			<?php endif; ?>
		</div>
		<?php
		tc10_media_field(
			'hero_media',
			null,
			array(
				'label' => __( 'Hero / panoramic portfolio image or reel', 'tc10' ),
				'size'  => 'tc10-wide',
				'class' => 'hero__media ratio-hero',
				'title' => wp_strip_all_tags( (string) $tc10_title ),
			)
		);
		?>
	</div>
</section>

<?php if ( $tc10_args ) : ?>
<section class="section why" id="why" aria-labelledby="why-title">
	<div class="container split">
		<h2 class="h2 split__aside" id="why-title"><?php echo esc_html( tc10_field( 'why_title' ) ? tc10_field( 'why_title' ) : __( 'Why partner with us', 'tc10' ) ); ?></h2>
		<ol class="arguments split__main">
			<?php foreach ( $tc10_args as $tc10_i => $tc10_arg ) : ?>
				<li class="argument">
					<span class="argument__number"><?php echo esc_html( tc10_number( $tc10_i + 1 ) ); ?></span>
					<div class="argument__head">
						<?php if ( ! empty( $tc10_arg['headline'] ) ) : ?>
							<p class="argument__label"><?php echo esc_html( $tc10_arg['title'] ); ?></p>
							<h3 class="argument__title"><?php echo esc_html( $tc10_arg['headline'] ); ?></h3>
						<?php else : ?>
							<h3 class="argument__title"><?php echo esc_html( $tc10_arg['title'] ); ?></h3>
						<?php endif; ?>
					</div>
					<p class="argument__text"><?php echo esc_html( $tc10_arg['text'] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>
<?php endif; ?>

<?php if ( tc10_field( 'expertise_title' ) || tc10_field( 'expertise_headline' ) || $tc10_caps ) : ?>
<section class="section expertise" id="expertise" aria-labelledby="expertise-title">
	<div class="container split">
		<div class="split__aside expertise__aside">
			<div>
				<?php tc10_numbered_heading( $tc10_n + 1, 'expertise', 'h2', 'h2', 'expertise-title' ); ?>
			</div>
			<?php if ( tc10_field( 'expertise_text' ) ) : ?>
				<p class="expertise__text"><?php echo esc_html( tc10_field( 'expertise_text' ) ); ?></p>
			<?php endif; ?>
		</div>
		<ul class="tiles split__main<?php echo count( $tc10_caps ) >= 7 ? ' tiles--4' : ''; ?>">
			<?php foreach ( $tc10_caps as $tc10_cap ) : ?>
				<li class="tile">
					<?php
					$tc10_tag  = ! empty( $tc10_cap['url'] ) ? 'a' : 'div';
					$tc10_href = ! empty( $tc10_cap['url'] ) ? ' href="' . esc_url( $tc10_cap['url'] ) . '"' : '';
					?>
					<<?php echo esc_html( $tc10_tag ) . $tc10_href; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?> class="tile__inner">
						<?php
						if ( ! empty( $tc10_cap['image'] ) ) {
							echo wp_get_attachment_image(
								(int) $tc10_cap['image'],
								'tc10-tile',
								false,
								array(
									'class'   => 'tile__image',
									'sizes'   => '(min-width: 1248px) 256px, (min-width: 768px) 22vw, 45vw',
									'loading' => 'lazy',
									'alt'     => '',
								)
							);
						}
						?>
						<span class="tile__label"><?php echo esc_html( $tc10_cap['label'] ); ?> <span class="arrow" aria-hidden="true">→</span></span>
					</<?php echo esc_html( $tc10_tag ); ?>>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
<?php endif; ?>

<?php if ( tc10_field( 'manifesto_title' ) || tc10_field( 'manifesto_headline' ) ) : ?>
<section class="section statement" aria-labelledby="statement-title">
	<div class="container">
		<?php tc10_numbered_heading( $tc10_n + 2, 'manifesto', 'h2', 'statement__title', 'statement-title' ); ?>
		<?php if ( tc10_field( 'manifesto_text' ) ) : ?>
			<p class="statement__text"><?php echo esc_html( tc10_field( 'manifesto_text' ) ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php endif; ?>

<section class="section about" id="about" aria-label="<?php esc_attr_e( 'About us', 'tc10' ); ?>">
	<div class="container">
		<?php if ( tc10_field( 'intl_title' ) || tc10_field( 'intl_headline' ) ) : ?>
			<div class="about__intl">
				<?php
				tc10_media_field(
					'intl_media',
					null,
					array(
						'label' => __( 'International / institutional photo', 'tc10' ),
						'size'  => 'tc10-half',
						'sizes' => '(min-width: 1248px) 585px, (min-width: 768px) 48vw, calc(100vw - 48px)',
						'class' => 'about__intl-media',
					)
				);
				?>
				<div class="about__intl-text">
					<?php tc10_numbered_heading( $tc10_n + 3, 'intl', 'h2', 'h2' ); ?>
					<?php if ( tc10_field( 'intl_text' ) ) : ?>
						<p class="body-l"><?php echo esc_html( tc10_field( 'intl_text' ) ); ?></p>
					<?php endif; ?>
				</div>
			</div>
		<?php endif; ?>

		<div class="about__team">
			<div class="about__team-text">
				<h2 class="h2"><?php echo esc_html( tc10_field( 'team_title' ) ? tc10_field( 'team_title' ) : __( 'Our team', 'tc10' ) ); ?></h2>
				<?php if ( tc10_field( 'team_text' ) ) : ?>
					<div class="body-m"><?php echo wp_kses_post( tc10_field( 'team_text' ) ); ?></div>
				<?php endif; ?>
				<?php if ( tc10_team_url() ) : ?>
					<a class="text-link" href="<?php echo esc_url( tc10_team_url() ); ?>"><?php echo esc_html( tc10_field( 'team_link_text' ) ?? __( 'Meet the team', 'tc10' ) ); ?> <span class="arrow" aria-hidden="true">→</span></a>
				<?php endif; ?>
			</div>
			<?php
			tc10_media_field(
				'team_media',
				null,
				array(
					'label' => __( 'Team / portrait image', 'tc10' ),
					'size'  => 'tc10-portrait',
					'sizes' => '(min-width: 1248px) 405px, (min-width: 768px) 34vw, calc(100vw - 48px)',
					'class' => 'about__team-media',
				)
			);
			?>
		</div>

		<div class="about__pair">
			<?php
			tc10_media_field(
				'pair_one',
				null,
				array(
					'label' => __( 'Team / working environment', 'tc10' ),
					'size'  => 'tc10-half',
					'sizes' => '(min-width: 1248px) 548px, 46vw',
					'class' => 'about__pair-one',
				)
			);
			tc10_media_field(
				'pair_two',
				null,
				array(
					'label' => __( 'Team / working environment', 'tc10' ),
					'size'  => 'tc10-half',
					'sizes' => '(min-width: 1248px) 355px, 46vw',
					'class' => 'about__pair-two',
				)
			);
			?>
		</div>
	</div>
</section>

<?php
$tc10_clients = tc10_field( 'clients' );
if ( is_array( $tc10_clients ) && $tc10_clients ) :
	?>
<section class="section clients" aria-labelledby="clients-title">
	<div class="container">
		<h2 class="h2" id="clients-title"><?php echo esc_html( tc10_field( 'clients_title' ) ? tc10_field( 'clients_title' ) : __( 'Clients', 'tc10' ) ); ?></h2>
		<ul class="clients__list">
			<?php foreach ( $tc10_clients as $tc10_client ) : ?>
				<li class="clients__item">
					<?php
					$tc10_inner = ! empty( $tc10_client['logo'] )
						? wp_get_attachment_image(
							(int) $tc10_client['logo'],
							'tc10-logo',
							false,
							array(
								'alt'     => $tc10_client['name'],
								'loading' => 'lazy',
							)
						)
						: '<span>' . esc_html( $tc10_client['name'] ) . '</span>';
					if ( ! empty( $tc10_client['url'] ) ) {
						$tc10_inner = '<a href="' . esc_url( $tc10_client['url'] ) . '" target="_blank" rel="noopener">' . $tc10_inner . '</a>';
					}
					echo $tc10_inner; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built from escaped parts.
					?>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
<?php endif; ?>

<?php
$tc10_faq = array_filter(
	(array) tc10_field( 'faq' ),
	function ( $row ) {
		return ! empty( $row['question'] ) && ! empty( $row['answer'] );
	}
);
if ( $tc10_faq ) :
	?>
<section class="section faq" id="faq" aria-labelledby="faq-title">
	<div class="container split">
		<h2 class="h2 split__aside" id="faq-title"><?php echo esc_html( tc10_field( 'faq_title' ) ? tc10_field( 'faq_title' ) : __( 'Questions and answers', 'tc10' ) ); ?></h2>
		<div class="faq__list split__main">
			<?php foreach ( $tc10_faq as $tc10_q ) : ?>
				<details class="faq__item">
					<summary class="faq__question"><?php echo esc_html( $tc10_q['question'] ); ?></summary>
					<div class="faq__answer body-m prose"><?php echo wp_kses_post( $tc10_q['answer'] ); ?></div>
				</details>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<?php
$tc10_show_insights = tc10_field( 'insights_show' );
$tc10_posts         = ( null === $tc10_show_insights || $tc10_show_insights )
	? get_posts(
		array(
			'post_type'      => 'post',
			'posts_per_page' => 3,
			'fields'         => 'ids',
		)
	)
	: array();
if ( $tc10_posts ) :
	$tc10_blog = (int) get_option( 'page_for_posts' );
	?>
<section class="section insights" aria-labelledby="insights-title">
	<div class="container">
		<h2 class="h2" id="insights-title"><?php echo esc_html( tc10_field( 'insights_title' ) ? tc10_field( 'insights_title' ) : __( 'Insights', 'tc10' ) ); ?></h2>
		<div class="grid-3">
			<?php
			foreach ( $tc10_posts as $tc10_post ) {
				tc10_insight_card( $tc10_post );
			}
			?>
		</div>
		<?php if ( $tc10_blog ) : ?>
			<p class="center"><a class="button" href="<?php echo esc_url( get_permalink( $tc10_blog ) ); ?>"><?php esc_html_e( 'View all articles', 'tc10' ); ?></a></p>
		<?php endif; ?>
	</div>
</section>
<?php endif; ?>

<?php
get_footer();
