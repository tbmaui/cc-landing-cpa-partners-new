<?php
/**
 * Title: Page — CPA Partner Program
 * Slug: cc-modern/page-cpa-partners-new
 * Categories: cc-page-starters
 * Block Types: core/post-content
 * Post Types: page
 * Description: CPA Partner Program page from Brittany's approved Lovable design ("Bookkeeping Built for CPAs"): photo hero, trust strip, problem band, five benefits, five-step partnership, what we handle, CPA testimonials, technology, getting started, FAQ, closing call to action and partner enquiry form.
 * Keywords: cpa, partner, referral, accounting firm, bookkeeping, full page
 * Viewport Width: 1400
 *
 * @package cc-modern
 */

if ( ! function_exists( 'cc_modern_cpa_icon' ) ) {
	/**
	 * Outline icons used by the approved CPA design (Lucide, ISC licence).
	 *
	 * @param string $name Icon key.
	 * @return string Inline SVG markup.
	 */
	function cc_modern_cpa_icon( $name ) {
		$paths = array(
			'users'     => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
			'shield'    => '<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/>',
			'calendar'  => '<path d="M8 2v4"/><path d="M16 2v4"/><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M3 10h18"/><path d="m9 16 2 2 4-4"/>',
			'handshake' => '<path d="m11 17 2 2a1 1 0 1 0 3-3"/><path d="m14 14 2.5 2.5a1 1 0 1 0 3-3l-3.88-3.88a3 3 0 0 0-4.24 0l-.88.88a1 1 0 1 1-3-3l2.81-2.81a5.79 5.79 0 0 1 7.06-.87l.47.28a2 2 0 0 0 1.42.25L21 4"/><path d="m21 3 1 11h-2"/><path d="M3 3 2 14l6.5 6.5a1 1 0 1 0 3-3"/><path d="M3 4h8"/>',
			'sparkles'  => '<path d="M9.937 15.5A2 2 0 0 0 8.5 14.063l-6.135-1.582a.5.5 0 0 1 0-.962L8.5 9.936A2 2 0 0 0 9.937 8.5l1.582-6.135a.5.5 0 0 1 .963 0L14.063 8.5A2 2 0 0 0 15.5 9.937l6.135 1.581a.5.5 0 0 1 0 .964L15.5 14.063a2 2 0 0 0-1.437 1.437l-1.582 6.135a.5.5 0 0 1-.963 0z"/><path d="M20 3v4"/><path d="M22 5h-4"/><path d="M4 17v2"/><path d="M5 18H3"/>',
			'chart'     => '<path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-3 3"/>',
			'headset'   => '<path d="M3 11h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-5Zm0 0a9 9 0 1 1 18 0m0 0v5a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3Z"/><path d="M21 16v2a4 4 0 0 1-4 4h-5"/>',
			'bot'       => '<path d="M12 8V4H8"/><rect width="16" height="12" x="4" y="8" rx="2"/><path d="M2 14h2"/><path d="M20 14h2"/><path d="M15 13v2"/><path d="M9 13v2"/>',
			'check'     => '<path d="M20 6 9 17l-5-5"/>',
			'star'      => '<polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" fill="currentColor"/>',
		);
		return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths[ $name ] . '</svg>';
	}

	/**
	 * A row of buttons. Each entry is array( label, href, variant, extra class ). Variant is '' (orange), 'ghost' (outline on dark), 'outline' (green outline) or 'brand' (solid green).
	 *
	 * @param array  $buttons Button definitions.
	 * @param string $extra   Extra class names on the row.
	 * @return string Block markup.
	 */
	function cc_modern_cpa_buttons( $buttons, $extra = '' ) {
		$class = trim( 'cc-actions ' . $extra );
		$out   = '<!-- wp:buttons {"className":"' . $class . '"} -->' . "\n" . '<div class="wp-block-buttons ' . $class . '">' . "\n";
		foreach ( $buttons as $b ) {
			$bclass = 'cc-btn cc-cpa-btn' . ( empty( $b[2] ) ? '' : ' cc-btn--' . $b[2] ) . ( empty( $b[3] ) ? '' : ' ' . $b[3] );
			$out   .= '<!-- wp:button {"className":"' . $bclass . '"} -->' . "\n"
				. '<div class="wp-block-button ' . $bclass . '"><a class="wp-block-button__link wp-element-button" href="' . esc_attr( $b[1] ) . '">' . esc_html( $b[0] ) . "</a></div>\n"
				. "<!-- /wp:button -->\n";
		}
		return $out . "</div>\n<!-- /wp:buttons -->\n";
	}

	/**
	 * A plain paragraph block.
	 *
	 * @param string $text  Paragraph text.
	 * @param string $class Optional class name.
	 * @return string Block markup.
	 */
	function cc_modern_cpa_p( $text, $class = '' ) {
		if ( '' === $class ) {
			return "<!-- wp:paragraph -->\n<p>" . esc_html( $text ) . "</p>\n<!-- /wp:paragraph -->\n";
		}
		return '<!-- wp:paragraph {"className":"' . $class . '"} -->' . "\n" . '<p class="' . $class . '">' . esc_html( $text ) . "</p>\n<!-- /wp:paragraph -->\n";
	}

	/**
	 * An inline icon wrapped in an HTML block.
	 *
	 * @param string $name  Icon key.
	 * @param string $class Wrapper class.
	 * @return string Block markup.
	 */
	function cc_modern_cpa_iconblock( $name, $class ) {
		return "<!-- wp:html -->\n" . '<span class="' . esc_attr( $class ) . '">' . cc_modern_cpa_icon( $name ) . "</span>\n<!-- /wp:html -->\n";
	}

	/**
	 * A level-3 heading block.
	 *
	 * @param string $text  Heading text.
	 * @param string $class Optional class name.
	 * @return string Block markup.
	 */
	function cc_modern_cpa_h3( $text, $class = '' ) {
		if ( '' === $class ) {
			return '<!-- wp:heading {"level":3} -->' . "\n" . '<h3 class="wp-block-heading">' . esc_html( $text ) . "</h3>\n<!-- /wp:heading -->\n";
		}
		return '<!-- wp:heading {"level":3,"className":"' . $class . '"} -->' . "\n" . '<h3 class="wp-block-heading ' . $class . '">' . esc_html( $text ) . "</h3>\n<!-- /wp:heading -->\n";
	}
}

$cc_cpa_talk = '#consultation';

$cc_cpa_benefits = array(
	array( 'users', __( 'Expand Capacity Without Expanding Headcount', 'cc-modern' ), __( 'Support more clients without adding another full-time bookkeeper to your payroll. We provide ongoing bookkeeping support that helps your firm manage growing demand.', 'cc-modern' ) ),
	array( 'shield', __( 'Spend Less Time Cleaning Up Books', 'cc-modern' ), __( 'Reduce the scramble of missing transactions, unreconciled accounts, and inconsistent records. Organized bookkeeping helps your team work with more dependable financial information.', 'cc-modern' ) ),
	array( 'calendar', __( 'Make Tax Season Less Reactive', 'cc-modern' ), __( 'When bookkeeping stays current throughout the year, your team can spend less time reconstructing financial activity and more time preparing returns and developing tax strategies.', 'cc-modern' ) ),
	array( 'handshake', __( 'Keep Your Client Relationships Strong', 'cc-modern' ), __( "You're the trusted advisor. We're the bookkeeping partner. We work directly with your clients while keeping your firm informed and involved in the financial picture.", 'cc-modern' ) ),
	array( 'sparkles', __( 'Take High-Maintenance Bookkeeping Off Your Plate', 'cc-modern' ), __( 'Every firm has clients who need extra attention. We help organize their financial processes, address bookkeeping backlogs, and establish more consistent day-to-day support.', 'cc-modern' ) ),
);

$cc_cpa_steps = array(
	array( __( 'You Introduce Us', 'cc-modern' ), __( 'When a client needs bookkeeping support, you introduce Complete Controller as a trusted resource.', 'cc-modern' ) ),
	array( __( 'We Learn What the Client Needs', 'cc-modern' ), __( "We evaluate the client's bookkeeping situation, identify outstanding issues, and discuss the support needed moving forward.", 'cc-modern' ) ),
	array( __( 'We Handle the Day-to-Day Work', 'cc-modern' ), __( 'Our team manages the agreed-upon bookkeeping responsibilities, including transaction management, reconciliations, and ongoing financial reporting.', 'cc-modern' ) ),
	array( __( 'You Stay the Trusted Advisor', 'cc-modern' ), __( "Your firm continues providing tax, advisory, and strategic guidance while staying connected to the client's financial information.", 'cc-modern' ) ),
	array( __( 'We Keep Working Together', 'cc-modern' ), __( "As your clients' needs evolve, we collaborate to support more organized financial operations and smoother communication.", 'cc-modern' ) ),
);

$cc_cpa_handles = array(
	array( __( 'Transaction management', 'cc-modern' ), __( 'Organizing and recording day-to-day financial activity.', 'cc-modern' ) ),
	array( __( 'Bank and account reconciliations', 'cc-modern' ), __( 'Helping identify discrepancies and maintain consistent records.', 'cc-modern' ) ),
	array( __( 'Monthly financial reporting', 'cc-modern' ), __( 'Providing organized financial information for business decisions and CPA review.', 'cc-modern' ) ),
	array( __( 'Bookkeeping cleanup and catch-up', 'cc-modern' ), __( 'Addressing backlogs, inconsistencies, and outstanding bookkeeping issues.', 'cc-modern' ) ),
	array( __( 'Ongoing bookkeeping management', 'cc-modern' ), __( 'Supporting regular financial workflows and record maintenance.', 'cc-modern' ) ),
	array( __( 'Collaborative financial access', 'cc-modern' ), __( 'Helping CPAs stay connected to the financial information they need.', 'cc-modern' ) ),
);

$cc_cpa_testimonials = array(
	array( 'Bob King, CPA', 'Hall & Company', __( "To start I gave Complete Controller one of my most challenging clients. That client used to call me all the time with one fire-drill after another. My best testimony to Complete Controller's expertise and ability to win over the toughest cases is just this: That client doesn't call me all the time anymore! They are a great resource for my firm.", 'cc-modern' ) ),
	array( 'Jason Bennett, CPA', 'Baroldi & Associates', __( "Complete Controller's work is clean and requires only very minimal adjustments. This makes our job easier. I can see why our client changed bookkeeping services.", 'cc-modern' ) ),
	array( 'Rob Henderson, CPA, MST', 'Windes', __( 'It sounds like we have referred several clients to Complete Controller and they are all happy. Everyone here knows who you are and what you do so we are referring all of our bookkeeping to Complete Controller. Thank you for your help and being a trusted resource to our clients.', 'cc-modern' ) ),
);

$cc_cpa_tech = array(
	array( 'chart', __( 'Financial Visibility', 'cc-modern' ), __( 'Access organized financial records and reporting through our cloud-based platform, helping your team review client financial activity without unnecessary back-and-forth.', 'cc-modern' ) ),
	array( 'headset', __( 'Real Human Support', 'cc-modern' ), __( 'Our U.S.-based bookkeeping professionals work directly with clients and collaborate with CPA partners when questions or financial issues arise.', 'cc-modern' ) ),
	array( 'bot', __( 'Meet CAS-i, Your AI Concierge', 'cc-modern' ), __( 'CAS-i brings an additional layer of technology-enabled support to the Complete Controller experience, helping users access assistance and financial information.', 'cc-modern' ) ),
);

$cc_cpa_start = array(
	array( __( "Tell Us What's Happening", 'cc-modern' ), __( "We'll learn about your firm, your clients, and the bookkeeping challenges creating extra work.", 'cc-modern' ) ),
	array( __( 'Review a Sample Set of Books', 'cc-modern' ), __( "We'll review a sample set of client books at no cost to help identify bookkeeping needs and potential next steps.", 'cc-modern' ) ),
	array( __( 'Explore the Right Support', 'cc-modern' ), __( "We'll discuss how Complete Controller can help and which responsibilities make sense to transition.", 'cc-modern' ) ),
	array( __( "Move Forward When You're Ready", 'cc-modern' ), __( 'You decide which clients to introduce and when to begin.', 'cc-modern' ) ),
);

$cc_cpa_faqs = array(
	array( __( 'How does Complete Controller work with CPA firms?', 'cc-modern' ), __( 'Complete Controller provides outsourced bookkeeping and accounting support for clients referred by CPA firms. We manage the agreed-upon day-to-day bookkeeping responsibilities while the CPA firm continues handling tax, advisory, and strategic services.', 'cc-modern' ) ),
	array( __( 'Will we lose control of our client relationships?', 'cc-modern' ), __( "No. Your firm remains the client's trusted tax and advisory resource. Complete Controller works alongside your practice as a bookkeeping partner, with clear responsibilities and ongoing collaboration.", 'cc-modern' ) ),
	array( __( 'Does Complete Controller offer white-label bookkeeping?', 'cc-modern' ), __( 'No. Complete Controller does not white-label its services. Clients are introduced to us as a trusted bookkeeping partner, creating transparency about who handles their financial records.', 'cc-modern' ) ),
	array( __( 'Can you help with clients whose books are behind?', 'cc-modern' ), __( 'Yes. We work with clients who need bookkeeping cleanup, catch-up services, and ongoing financial management. We review their current records to determine the work needed to establish a more consistent bookkeeping process.', 'cc-modern' ) ),
	array( __( 'Can we refer just one client?', 'cc-modern' ), __( 'Absolutely. You can start with one client and evaluate the partnership before introducing others.', 'cc-modern' ) ),
	array( __( 'How does outsourcing bookkeeping help a CPA firm grow?', 'cc-modern' ), __( 'A reliable bookkeeping partner can help CPA firms support additional clients without building out the same level of internal bookkeeping capacity. It can also free up time for tax planning, advisory work, and client relationship management.', 'cc-modern' ) ),
	array( __( 'Will our firm still have access to client financial information?', 'cc-modern' ), __( "Complete Controller's cloud-based platform supports collaborative access to financial information, allowing CPA partners to review client records and work with the bookkeeping team.", 'cc-modern' ) ),
	array( __( 'Is there a setup fee for referred clients?', 'cc-modern' ), __( 'Complete Controller currently describes a waived setup fee for direct CPA referrals. Specific pricing and engagement terms should be confirmed during the partnership conversation.', 'cc-modern' ) ),
	array( __( 'What types of CPA firms benefit from this partnership?', 'cc-modern' ), __( 'CPA firms that want to reduce bookkeeping workload, support clients with ongoing accounting needs, minimize cleanup work, or dedicate more internal resources to tax and advisory services may benefit from working with Complete Controller.', 'cc-modern' ) ),
	array( __( 'How do we get started?', 'cc-modern' ), __( "Schedule a conversation with our team. We'll learn about your firm's needs, discuss potential client referrals, and explore how the partnership could work.", 'cc-modern' ) ),
);

?>
<!-- wp:group {"className":"cc-starter-page cc-starter-page--cpa","layout":{"type":"default"}} -->
<div class="wp-block-group cc-starter-page cc-starter-page--cpa">

<!-- wp:group {"tagName":"section","className":"cc-section cc-cpa-hero","templateLock":"contentOnly","layout":{"type":"default"}} -->
<section class="wp-block-group cc-section cc-cpa-hero">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"cc-cpa-hero__media"} -->
<figure class="wp-block-image size-full cc-cpa-hero__media"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/cpa-partners/hero.jpg' ); ?>" alt="<?php esc_attr_e( 'CPA and bookkeeper collaborating over client financials', 'cc-modern' ); ?>" width="1920" height="1088"/></figure>
<!-- /wp:image -->
<!-- wp:group {"className":"cc-container cc-cpa-hero__copy","layout":{"type":"default"}} -->
<div class="wp-block-group cc-container cc-cpa-hero__copy">
<?php echo cc_modern_cpa_p( __( 'CPA Partner Program', 'cc-modern' ), 'cc-eyebrow cc-cpa-eyebrow--accent' ); ?>
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e( 'Bookkeeping Built for CPAs', 'cc-modern' ); ?></h1>
<!-- /wp:heading -->
<?php
echo cc_modern_cpa_p( __( 'More capacity. Cleaner books. Less on your plate.', 'cc-modern' ), 'cc-cpa-tagline' );
echo cc_modern_cpa_p( __( 'Your clients need reliable bookkeeping. Your team needs room to focus on higher-value work.', 'cc-modern' ), 'cc-cpa-lead cc-cpa-lead--large' );
echo cc_modern_cpa_p( __( "Complete Controller partners with CPA firms to handle day-to-day bookkeeping, reduce cleanup headaches, and keep client financials organized without adding to your team's workload.", 'cc-modern' ), 'cc-cpa-lead' );
echo cc_modern_cpa_buttons(
	array(
		array( __( "Let's Talk About Your Firm", 'cc-modern' ), $cc_cpa_talk, '' ),
		array( __( 'Explore the CPA Partner Program', 'cc-modern' ), '#how', 'ghost' ),
	)
);
?>
<!-- wp:paragraph {"className":"cc-cpa-hero__note"} -->
<p class="cc-cpa-hero__note"><strong><?php esc_html_e( 'Real people. Real conversations. Real collaboration.', 'cc-modern' ); ?></strong> <?php esc_html_e( 'A dedicated U.S.-based team that works alongside your firm, supports your clients, and keeps you in the loop.', 'cc-modern' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","className":"cc-cpa-trust","templateLock":"contentOnly","layout":{"type":"default"}} -->
<section class="wp-block-group cc-cpa-trust">
<!-- wp:paragraph {"className":"cc-container cc-cpa-trust__row"} -->
<p class="cc-container cc-cpa-trust__row"><span><?php esc_html_e( 'Supporting CPA Firms Nationwide', 'cc-modern' ); ?></span><span class="cc-cpa-dot" aria-hidden="true">•</span><span><?php esc_html_e( 'Dedicated Bookkeeping Teams', 'cc-modern' ); ?></span><span class="cc-cpa-dot" aria-hidden="true">•</span><span><?php esc_html_e( 'Collaborative Financial Technology', 'cc-modern' ); ?></span></p>
<!-- /wp:paragraph -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","className":"cc-section cc-section--dark cc-cpa-problem","templateLock":"contentOnly","layout":{"type":"default"}} -->
<section class="wp-block-group cc-section cc-section--dark cc-cpa-problem">
<!-- wp:group {"className":"cc-container cc-cpa-split","layout":{"type":"default"}} -->
<div class="wp-block-group cc-container cc-cpa-split">
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( "Your Team Wasn't Hired to", 'cc-modern' ); ?> <em><?php esc_html_e( 'Chase Missing Receipts.', 'cc-modern' ); ?></em></h2>
<!-- /wp:heading -->
<!-- wp:group {"className":"cc-cpa-prose","layout":{"type":"default"}} -->
<div class="wp-block-group cc-cpa-prose">
<?php
echo cc_modern_cpa_p( __( 'Yet somehow, bookkeeping cleanup, unreconciled accounts, and last-minute client requests keep landing on your desk.', 'cc-modern' ), 'cc-cpa-lead--large' );
echo cc_modern_cpa_p( __( 'Sound familiar?', 'cc-modern' ), 'cc-cpa-tagline cc-cpa-tagline--light' );
echo cc_modern_cpa_p( __( 'You want to spend more time advising clients, developing tax strategies, and growing your practice. Instead, your team is untangling financial records and managing bookkeeping issues that should have been resolved months ago.', 'cc-modern' ), 'cc-cpa-lead--large' );
echo cc_modern_cpa_p( __( "That's where Complete Controller comes in. We take care of the ongoing bookkeeping work so your firm can spend less time reacting and more time doing what it does best.", 'cc-modern' ), 'cc-cpa-lead--large cc-cpa-strong' );
?>
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","className":"cc-section cc-cpa-why cc-cpa-tinted","templateLock":"contentOnly","layout":{"type":"default"}} -->
<section class="wp-block-group cc-section cc-cpa-why cc-cpa-tinted">
<!-- wp:group {"className":"cc-container","layout":{"type":"default"}} -->
<div class="wp-block-group cc-container">
<?php echo cc_modern_cpa_p( __( 'Why CPA firms partner with us', 'cc-modern' ), 'cc-eyebrow' ); ?>
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'More Capacity. Cleaner Books. Stronger Client Relationships.', 'cc-modern' ); ?></h2>
<!-- /wp:heading -->
<?php echo cc_modern_cpa_p( __( "A great bookkeeping partnership should make your job easier, not create another relationship to manage. Here's what changes when Complete Controller joins your extended team.", 'cc-modern' ), 'cc-cpa-intro' ); ?>
<!-- wp:group {"className":"cc-cpa-benefits","layout":{"type":"default"}} -->
<div class="wp-block-group cc-cpa-benefits">
<?php foreach ( $cc_cpa_benefits as $cc_cpa_b ) : ?>
<!-- wp:group {"tagName":"article","className":"cc-cpa-card","layout":{"type":"default"}} -->
<article class="wp-block-group cc-cpa-card">
<?php
echo cc_modern_cpa_iconblock( $cc_cpa_b[0], 'cc-cpa-card__icon' );
echo cc_modern_cpa_h3( $cc_cpa_b[1] );
echo cc_modern_cpa_p( $cc_cpa_b[2] );
?>
</article>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:group -->
<?php echo cc_modern_cpa_buttons( array( array( __( 'Talk About Your Bookkeeping Challenges', 'cc-modern' ), $cc_cpa_talk, 'outline' ) ) ); ?>
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","anchor":"how","className":"cc-section cc-cpa-how","templateLock":"contentOnly","layout":{"type":"default"}} -->
<section id="how" class="wp-block-group cc-section cc-cpa-how">
<!-- wp:group {"className":"cc-container","layout":{"type":"default"}} -->
<div class="wp-block-group cc-container">
<?php echo cc_modern_cpa_p( __( 'How the partnership works', 'cc-modern' ), 'cc-eyebrow' ); ?>
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Your Clients. Your Relationships.', 'cc-modern' ); ?> <em><?php esc_html_e( 'Our Bookkeeping Expertise.', 'cc-modern' ); ?></em></h2>
<!-- /wp:heading -->
<?php echo cc_modern_cpa_p( __( "We believe great CPA partnerships are built on collaboration, transparency, and clearly defined responsibilities. Here's how we work together.", 'cc-modern' ), 'cc-cpa-intro' ); ?>
<!-- wp:group {"className":"cc-cpa-steps","layout":{"type":"default"}} -->
<div class="wp-block-group cc-cpa-steps">
<?php foreach ( $cc_cpa_steps as $cc_cpa_i => $cc_cpa_s ) : ?>
<!-- wp:group {"className":"cc-cpa-step","layout":{"type":"default"}} -->
<div class="wp-block-group cc-cpa-step">
<?php
echo cc_modern_cpa_p( (string) ( $cc_cpa_i + 1 ), 'cc-cpa-step__num' );
echo cc_modern_cpa_h3( $cc_cpa_s[0] );
echo cc_modern_cpa_p( $cc_cpa_s[1] );
?>
</div>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"cc-cpa-result","layout":{"type":"default"}} -->
<div class="wp-block-group cc-cpa-result">
<!-- wp:paragraph {"className":"cc-cpa-result__text"} -->
<p class="cc-cpa-result__text"><em><?php esc_html_e( 'The result?', 'cc-modern' ); ?></em> <?php esc_html_e( 'Less bookkeeping friction for your firm and a more consistent financial foundation for your clients.', 'cc-modern' ); ?></p>
<!-- /wp:paragraph -->
<?php echo cc_modern_cpa_buttons( array( array( __( 'Explore a CPA Partnership', 'cc-modern' ), $cc_cpa_talk, 'brand' ) ) ); ?>
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","className":"cc-section cc-cpa-handle cc-cpa-tinted","templateLock":"contentOnly","layout":{"type":"default"}} -->
<section class="wp-block-group cc-section cc-cpa-handle cc-cpa-tinted">
<!-- wp:group {"className":"cc-container","layout":{"type":"default"}} -->
<div class="wp-block-group cc-container">
<?php echo cc_modern_cpa_p( __( 'What we handle', 'cc-modern' ), 'cc-eyebrow' ); ?>
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( "The Bookkeeping Work Your Team Shouldn't Have to Chase", 'cc-modern' ); ?></h2>
<!-- /wp:heading -->
<?php echo cc_modern_cpa_p( __( "From catching up overdue accounts to maintaining ongoing financial records, Complete Controller helps keep your clients' books moving in the right direction.", 'cc-modern' ), 'cc-cpa-intro' ); ?>
<!-- wp:group {"className":"cc-cpa-handles","layout":{"type":"default"}} -->
<div class="wp-block-group cc-cpa-handles">
<?php foreach ( $cc_cpa_handles as $cc_cpa_h ) : ?>
<!-- wp:group {"className":"cc-cpa-handle__item","layout":{"type":"default"}} -->
<div class="wp-block-group cc-cpa-handle__item">
<?php echo cc_modern_cpa_iconblock( 'check', 'cc-cpa-tick' ); ?>
<!-- wp:group {"className":"cc-cpa-handle__copy","layout":{"type":"default"}} -->
<div class="wp-block-group cc-cpa-handle__copy">
<?php
echo cc_modern_cpa_p( $cc_cpa_h[0], 'cc-cpa-handle__title' );
echo cc_modern_cpa_p( $cc_cpa_h[1] );
?>
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:group -->
<?php
echo cc_modern_cpa_p( __( "Services and responsibilities are established according to each client's needs.", 'cc-modern' ), 'cc-cpa-small' );
echo cc_modern_cpa_p( __( "You focus on tax and advisory. We'll help keep the books ready for the conversation.", 'cc-modern' ), 'cc-cpa-tagline cc-cpa-tagline--brand' );
?>
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","className":"cc-section cc-cpa-testimonials","templateLock":"contentOnly","layout":{"type":"default"}} -->
<section class="wp-block-group cc-section cc-cpa-testimonials">
<!-- wp:group {"className":"cc-container","layout":{"type":"default"}} -->
<div class="wp-block-group cc-container">
<?php echo cc_modern_cpa_p( __( 'CPA testimonials', 'cc-modern' ), 'cc-eyebrow' ); ?>
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( "Don't Just Take Our Word for It.", 'cc-modern' ); ?> <em><?php esc_html_e( 'Ask the CPAs.', 'cc-modern' ); ?></em></h2>
<!-- /wp:heading -->
<?php echo cc_modern_cpa_p( __( 'CPA firms trust Complete Controller to support their clients, maintain organized financial records, and make day-to-day collaboration easier.', 'cc-modern' ), 'cc-cpa-intro' ); ?>
<!-- wp:group {"className":"cc-cpa-quotes","layout":{"type":"default"}} -->
<div class="wp-block-group cc-cpa-quotes">
<?php foreach ( $cc_cpa_testimonials as $cc_cpa_t ) : ?>
<!-- wp:html -->
<figure class="cc-cpa-quote">
<span class="cc-cpa-stars" role="img" aria-label="<?php esc_attr_e( '5 out of 5 stars', 'cc-modern' ); ?>"><?php echo str_repeat( cc_modern_cpa_icon( 'star' ), 5 ); ?></span>
<blockquote><p>&ldquo;<?php echo esc_html( $cc_cpa_t[2] ); ?>&rdquo;</p></blockquote>
<figcaption><span class="cc-cpa-avatar" aria-hidden="true"><?php echo esc_html( substr( $cc_cpa_t[0], 0, 1 ) ); ?></span><span><span class="cc-cpa-quote__name"><?php echo esc_html( $cc_cpa_t[0] ); ?></span><span class="cc-cpa-quote__firm"><?php echo esc_html( $cc_cpa_t[1] ); ?></span></span></figcaption>
</figure>
<!-- /wp:html -->
<?php endforeach; ?>
</div>
<!-- /wp:group -->
<?php echo cc_modern_cpa_buttons( array( array( __( 'See What Other CPAs Are Saying', 'cc-modern' ), $cc_cpa_talk, 'outline' ) ) ); ?>
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","className":"cc-section cc-section--dark cc-cpa-tech","templateLock":"contentOnly","layout":{"type":"default"}} -->
<section class="wp-block-group cc-section cc-section--dark cc-cpa-tech">
<!-- wp:group {"className":"cc-container cc-cpa-split cc-cpa-split--center","layout":{"type":"default"}} -->
<div class="wp-block-group cc-container cc-cpa-split cc-cpa-split--center">
<!-- wp:group {"className":"cc-cpa-tech__copy","layout":{"type":"default"}} -->
<div class="wp-block-group cc-cpa-tech__copy">
<?php echo cc_modern_cpa_p( __( 'Technology + human expertise', 'cc-modern' ), 'cc-eyebrow cc-cpa-eyebrow--accent' ); ?>
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Smart Technology. Experienced People.', 'cc-modern' ); ?> <em><?php esc_html_e( 'Better Collaboration.', 'cc-modern' ); ?></em></h2>
<!-- /wp:heading -->
<?php echo cc_modern_cpa_p( __( 'Technology should make your work easier, not add another layer of complexity. Complete Controller combines cloud-based accounting technology with experienced bookkeeping professionals to help CPA firms and their clients stay connected to financial information.', 'cc-modern' ), 'cc-cpa-lead--large' ); ?>
<!-- wp:group {"className":"cc-cpa-features","layout":{"type":"default"}} -->
<div class="wp-block-group cc-cpa-features">
<?php foreach ( $cc_cpa_tech as $cc_cpa_f ) : ?>
<!-- wp:group {"className":"cc-cpa-feature","layout":{"type":"default"}} -->
<div class="wp-block-group cc-cpa-feature">
<?php echo cc_modern_cpa_iconblock( $cc_cpa_f[0], 'cc-cpa-feature__icon' ); ?>
<!-- wp:group {"className":"cc-cpa-feature__copy","layout":{"type":"default"}} -->
<div class="wp-block-group cc-cpa-feature__copy">
<?php
echo cc_modern_cpa_h3( $cc_cpa_f[1], 'cc-cpa-feature__title' );
echo cc_modern_cpa_p( $cc_cpa_f[2] );
?>
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:group -->
<?php echo cc_modern_cpa_p( __( 'Because even the smartest technology works better when experienced people are behind it.', 'cc-modern' ), 'cc-cpa-tagline cc-cpa-tagline--light' ); ?>
</div>
<!-- /wp:group -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"cc-cpa-tech__media"} -->
<figure class="wp-block-image size-full cc-cpa-tech__media"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/cpa-partners/tech.jpg' ); ?>" alt="<?php esc_attr_e( 'Bookkeeping professional reviewing a client financial dashboard', 'cc-modern' ); ?>" width="1200" height="1200"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","className":"cc-section cc-cpa-start","templateLock":"contentOnly","layout":{"type":"default"}} -->
<section class="wp-block-group cc-section cc-cpa-start">
<!-- wp:group {"className":"cc-container","layout":{"type":"default"}} -->
<div class="wp-block-group cc-container">
<?php echo cc_modern_cpa_p( __( 'Getting started', 'cc-modern' ), 'cc-eyebrow' ); ?>
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( "Let's Start With", 'cc-modern' ); ?> <em><?php esc_html_e( 'One Client.', 'cc-modern' ); ?></em></h2>
<!-- /wp:heading -->
<?php echo cc_modern_cpa_p( __( "You don't have to overhaul your practice or transition your entire client base to explore a partnership. Start with a conversation about one client who could benefit from better bookkeeping support.", 'cc-modern' ), 'cc-cpa-intro' ); ?>
<?php echo cc_modern_cpa_h3( __( "Here's What Happens Next", 'cc-modern' ), 'cc-cpa-kicker' ); ?>
<!-- wp:group {"className":"cc-cpa-startsteps","layout":{"type":"default"}} -->
<div class="wp-block-group cc-cpa-startsteps">
<?php foreach ( $cc_cpa_start as $cc_cpa_i => $cc_cpa_s ) : ?>
<!-- wp:group {"className":"cc-cpa-startstep","layout":{"type":"default"}} -->
<div class="wp-block-group cc-cpa-startstep">
<?php
/* translators: %d: step number. */
echo cc_modern_cpa_p( sprintf( __( 'Step %d', 'cc-modern' ), $cc_cpa_i + 1 ), 'cc-eyebrow cc-cpa-eyebrow--accent' );
?>
<!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading"><?php echo esc_html( $cc_cpa_s[0] ); ?></h4>
<!-- /wp:heading -->
<?php echo cc_modern_cpa_p( $cc_cpa_s[1], 'cc-cpa-small' ); ?>
</div>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:group -->
<?php
echo cc_modern_cpa_p( __( "No pressure to transition your entire client base. Just a practical conversation about making your firm's work easier.", 'cc-modern' ), 'cc-cpa-intro' );
echo cc_modern_cpa_buttons(
	array(
		array( __( "Let's Talk About Your Firm", 'cc-modern' ), $cc_cpa_talk, '' ),
		array( __( 'Request the CPA Partnership Guide', 'cc-modern' ), $cc_cpa_talk, 'outline', 'cc-cpa-guide' ),
	)
);
?>
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","anchor":"faq","className":"cc-section cc-cpa-faq cc-cpa-tinted","templateLock":"contentOnly","layout":{"type":"default"}} -->
<section id="faq" class="wp-block-group cc-section cc-cpa-faq cc-cpa-tinted">
<!-- wp:group {"className":"cc-container cc-cpa-faq__grid","layout":{"type":"default"}} -->
<div class="wp-block-group cc-container cc-cpa-faq__grid">
<!-- wp:group {"className":"cc-cpa-faq__head","layout":{"type":"default"}} -->
<div class="wp-block-group cc-cpa-faq__head">
<?php echo cc_modern_cpa_p( __( 'FAQ', 'cc-modern' ), 'cc-eyebrow' ); ?>
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Questions CPA Firms Ask Before Partnering With Us', 'cc-modern' ); ?></h2>
<!-- /wp:heading -->
<?php echo cc_modern_cpa_buttons( array( array( __( 'Talk With a Partnership Expert', 'cc-modern' ), $cc_cpa_talk, 'brand' ) ) ); ?>
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"cc-cpa-faqs","layout":{"type":"default"}} -->
<div class="wp-block-group cc-cpa-faqs">
<?php foreach ( $cc_cpa_faqs as $cc_cpa_f ) : ?>
<!-- wp:details {"className":"cc-cpa-faq__item"} -->
<details class="wp-block-details cc-cpa-faq__item"><summary><?php echo esc_html( $cc_cpa_f[0] ); ?></summary>
<!-- wp:paragraph -->
<p><?php echo esc_html( $cc_cpa_f[1] ); ?></p>
<!-- /wp:paragraph -->
</details>
<!-- /wp:details -->
<?php endforeach; ?>
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","className":"cc-section cc-section--dark cc-cpa-cta","templateLock":"contentOnly","layout":{"type":"default"}} -->
<section class="wp-block-group cc-section cc-section--dark cc-cpa-cta">
<!-- wp:group {"className":"cc-container cc-cpa-narrow cc-cpa-centered","layout":{"type":"default"}} -->
<div class="wp-block-group cc-container cc-cpa-narrow cc-cpa-centered">
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Your Next Growth Opportunity Shouldn\'t Come With', 'cc-modern' ); ?> <em><?php esc_html_e( 'More Bookkeeping Headaches.', 'cc-modern' ); ?></em></h2>
<!-- /wp:heading -->
<?php
echo cc_modern_cpa_p( __( "You built your firm to help clients make smarter financial decisions, not spend every week tracking down transactions and cleaning up accounts. Let's give your team more room to do what it does best.", 'cc-modern' ), 'cc-cpa-lead--large' );
echo cc_modern_cpa_p( __( 'Complete Controller handles the bookkeeping. You keep the trusted advisor relationship. Together, we help your clients move forward with greater financial clarity.', 'cc-modern' ) );
echo cc_modern_cpa_buttons(
	array(
		array( __( "Let's Talk About Your Firm", 'cc-modern' ), $cc_cpa_talk, '' ),
		array( __( 'Get the CPA Partnership Guide', 'cc-modern' ), $cc_cpa_talk, 'ghost', 'cc-cpa-guide' ),
	)
);
echo cc_modern_cpa_p( __( 'Real people. Real conversations. Real collaboration.', 'cc-modern' ), 'cc-cpa-tagline cc-cpa-tagline--light' );
?>
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","anchor":"consultation","className":"cc-section cc-consultation cc-cpa-form","templateLock":"contentOnly","backgroundColor":"cc-light","layout":{"type":"default"}} -->
<section id="consultation" class="wp-block-group cc-section cc-consultation cc-cpa-form has-cc-light-background-color has-background">
<!-- wp:group {"className":"cc-container","layout":{"type":"default"}} -->
<div class="wp-block-group cc-container">
<!-- wp:group {"className":"cc-grid cc-grid--prose cc-reveal","layout":{"type":"default"}} -->
<div class="wp-block-group cc-grid cc-grid--prose cc-reveal">
<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group">
<?php echo cc_modern_cpa_p( __( 'Start the conversation', 'cc-modern' ), 'cc-eyebrow' ); ?>
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Talk With a Partnership Expert', 'cc-modern' ); ?></h2>
<!-- /wp:heading -->
<?php echo cc_modern_cpa_p( __( "Tell us about your firm and the clients who could use better bookkeeping support. We'll take it from there.", 'cc-modern' ), 'cc-cpa-lead--large' ); ?>
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"cc-form","layout":{"type":"default"}} -->
<div class="wp-block-group cc-form">
<!-- wp:html -->
<form class="cc-consultation-form" data-cc-consultation data-cc-form-context="CPA partner enquiry" data-cc-submit-label="Let's Talk About Your Firm" novalidate>
	<div class="cc-form-response" role="status" aria-live="polite" hidden></div>
	<div class="cc-form-row">
		<label><span>Full name *</span><input type="text" name="name" placeholder="Jane Doe" autocomplete="name" required></label>
		<label><span>Work email *</span><input type="email" name="email" placeholder="you@firm.com" autocomplete="email" required></label>
	</div>
	<div class="cc-form-row">
		<label><span>Phone *</span><input type="tel" name="phone" placeholder="(555) 123-4567" autocomplete="tel" required></label>
		<label><span>Firm name</span><input type="text" name="company" placeholder="Your Firm Name" autocomplete="organization"></label>
	</div>
	<label><span>How many clients might you refer?</span><select name="clientsToRefer" data-cc-note="Clients they might refer"><option value="">Select an option</option><option>Just one to start</option><option>2–5</option><option>6–15</option><option>16+</option></select></label>
	<label><span>Tell us what's happening</span><textarea name="message" rows="4" placeholder="Tell us about your firm and your clients..."></textarea></label>
	<label class="cc-form-check"><input type="checkbox" name="wantsGuide" value="Yes" data-cc-note="Wants the CPA Partnership Guide"><span>Send me the CPA Partnership Guide</span></label>
	<button type="submit">Let's Talk About Your Firm</button>
</form>
<!-- /wp:html -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->

<?php
$cc_cpa_schema = array(
	'@context'   => 'https://schema.org',
	'@type'      => 'FAQPage',
	'mainEntity' => array_map(
		function ( $f ) {
			return array(
				'@type'          => 'Question',
				'name'           => $f[0],
				'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $f[1] ),
			);
		},
		$cc_cpa_faqs
	),
);
echo "<!-- wp:html -->\n<script type=\"application/ld+json\">" . str_replace( '</', '<\/', wp_json_encode( $cc_cpa_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) ) . "</script>\n<!-- /wp:html -->\n";
?>
</div>
<!-- /wp:group -->
