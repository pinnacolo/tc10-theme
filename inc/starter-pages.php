<?php
/**
 * Starter content of the expertise pages and the Our team page, from the Figma page
 * "TC10 — 9 new pages · desktop + mobile · revision 02". Texts in [brackets] and
 * "pending" labels are placeholders from the design, waiting for approved content.
 *
 * @package tc10
 */

defined( 'ABSPATH' ) || exit;

/**
 * Expertise pages.
 *
 * @return array<int, array<string, mixed>>
 */
function tc10_starter_expertise() {
	return array(
		array(
			'slug' => 'branding',
			'title' => 'Branding',
			'order' => 0,
			'fields' => array(
				'expertise_eyebrow' => 'Expertise',
				'expertise_summary' => 'A strong brand makes it easier to understand who you are, what you stand for and why you matter. We bring strategic thinking and creative expression together to build identities with a clear point of view.',
				'expertise_card_text' => 'Make your brand recognisable, meaningful and consistent wherever it appears.',
				'expertise_hero_label' => 'Brand identity in context / approved identity system and applications',
				'expertise_pov_title' => 'Make your brand unmistakable.',
				'expertise_pov_text' => 'The visual identity should translate a distinct positioning into a system that works across touchpoints. The decisions behind the identity matter as much as the final mark: what to express, what to simplify and how the brand should behave.',
				'expertise_scope_eyebrow' => 'Capabilities',
				'expertise_scope_title' => 'What we do',
				'expertise_scope_intro' => 'From a clear idea to a coherent identity',
				'expertise_services' => array(
					array(
						'title' => 'Brand strategy & positioning',
						'text' => 'Clarify the brand’s proposition, audience and differentiation.',
					),
					array(
						'title' => 'Verbal identity',
						'text' => 'Define the language, message and tone that express the brand.',
					),
					array(
						'title' => 'Visual identity',
						'text' => 'Translate strategy into a distinctive visual system.',
					),
					array(
						'title' => 'Brand applications',
						'text' => 'Extend the identity consistently across channels and formats.',
					),
				),
				'expertise_featured_eyebrow' => 'Selected work',
				'expertise_featured_title' => '',
				'expertise_featured_text' => 'The identity centres on a symbol of protection, with local signatures that connect the same visual system to different markets.',
				'expertise_featured_label' => 'Ocean Centres / symbol and local signatures',
				'expertise_row_layout' => 'pair',
				'expertise_row_one_label' => 'Ocean Centres / approved application in context',
				'expertise_row_two_label' => 'New Technologies Swiss / identity detail (optional second proof)',
				'expertise_row_title' => '',
				'expertise_row_text' => '',
				'expertise_related_title' => 'Connected expertise',
			),
			'case' => 'ocean-centres',
			'related' => array(
				'advertising',
				'content',
			),
		),
		array(
			'slug' => 'advertising',
			'title' => 'Advertising',
			'order' => 1,
			'fields' => array(
				'expertise_eyebrow' => 'Expertise',
				'expertise_summary' => 'The most effective campaigns start with an idea that can hold its meaning across different formats. We connect creative concept, message and execution to make communication relevant to people and useful to the business.',
				'expertise_card_text' => 'Build campaign ideas that connect brand and audience across channels.',
				'expertise_hero_label' => 'Campaign key visual / approved main artwork',
				'expertise_pov_title' => 'Ideas made to travel.',
				'expertise_pov_text' => 'A campaign must be more than a collection of pieces. Its core idea should survive changes in format, context and scale, from the first encounter with the brand to each subsequent contact.',
				'expertise_scope_eyebrow' => 'Capabilities',
				'expertise_scope_title' => 'What we do',
				'expertise_scope_intro' => 'One idea. Different ways to bring it to life.',
				'expertise_services' => array(
					array(
						'title' => 'Creative concept',
						'text' => 'Define a central campaign idea and its strategic rationale.',
					),
					array(
						'title' => 'Campaign development',
						'text' => 'Translate the idea into messages, visuals and formats.',
					),
					array(
						'title' => 'Film & creative production',
						'text' => 'Bring the concept to life through moving image and production.',
					),
					array(
						'title' => 'Campaign activation',
						'text' => 'Adapt the campaign for relevant touchpoints and contexts.',
					),
				),
				'expertise_featured_eyebrow' => 'Selected work',
				'expertise_featured_title' => '',
				'expertise_featured_text' => 'The campaign connected the traditions of Father’s Day and the World Cup, extending the central idea beyond the film into other formats and influencer content.',
				'expertise_featured_label' => 'Father’s Day / World Cup — campaign key visual or film still',
				'expertise_row_layout' => 'pair',
				'expertise_row_one_label' => 'Campaign adaptation / approved artwork',
				'expertise_row_two_label' => 'Campaign activation / approved piece',
				'expertise_row_title' => '',
				'expertise_row_text' => '',
				'expertise_related_title' => 'Connected expertise',
			),
			'case' => 'fathers-day-world-cup',
			'related' => array(
				'digital-marketing',
				'content',
			),
		),
		array(
			'slug' => 'digital-marketing',
			'title' => 'Digital marketing',
			'order' => 2,
			'fields' => array(
				'expertise_eyebrow' => 'Expertise',
				'expertise_summary' => 'Digital marketing connects the brand, the audience and the channels where decisions happen. A coordinated approach brings the message, formats and touchpoints into the same plan.',
				'expertise_card_text' => 'Connect digital channels, messages and touchpoints around clear objectives.',
				'expertise_hero_label' => 'Digital campaign / approved channel and format examples',
				'expertise_pov_title' => 'Connect the right moments.',
				'expertise_pov_text' => 'Different digital touchpoints have different roles. A clear plan defines how people discover the brand, engage with content and move towards a meaningful action, rather than treating each channel in isolation.',
				'expertise_scope_eyebrow' => 'Capabilities',
				'expertise_scope_title' => 'What we do',
				'expertise_scope_intro' => 'Plan for the whole journey',
				'expertise_services' => array(
					array(
						'title' => 'Digital strategy',
						'text' => 'Define the objectives, audience and role of each digital channel.',
					),
					array(
						'title' => 'Channel planning',
						'text' => 'Connect formats, messages and touchpoints around the intended journey.',
					),
					array(
						'title' => 'Digital campaigns',
						'text' => 'Develop coordinated creative assets for digital environments.',
					),
					array(
						'title' => 'Measurement planning',
						'text' => 'Define meaningful indicators and how to assess the work.',
					),
				),
				'expertise_featured_eyebrow' => 'Selected work',
				'expertise_featured_title' => '',
				'expertise_featured_text' => 'The campaign extended its idea into digital formats, including banners and a presence on recipe websites. These executions connected the campaign to environments relevant to its audience.',
				'expertise_featured_label' => 'Father’s Day / World Cup — banners in digital context',
				'expertise_row_layout' => 'pair',
				'expertise_row_one_label' => 'Approved banner and placement / desktop',
				'expertise_row_two_label' => 'Approved banner and placement / mobile',
				'expertise_row_title' => '',
				'expertise_row_text' => '',
				'expertise_related_title' => 'Connected expertise',
			),
			'case' => 'fathers-day-world-cup',
			'related' => array(
				'social-media',
				'performance',
			),
		),
		array(
			'slug' => 'social-media',
			'title' => 'Social media',
			'order' => 3,
			'fields' => array(
				'expertise_eyebrow' => 'Expertise',
				'expertise_summary' => 'Social channels are environments with their own formats, rhythms and behaviours. We approach social communication as a way to make brand ideas relevant in the contexts where people actually engage with them.',
				'expertise_card_text' => 'Create social communication that feels relevant to the channel and the audience.',
				'expertise_hero_label' => 'Social-first creative / approved native-format assets',
				'expertise_pov_title' => 'Make the brand part of the conversation.',
				'expertise_pov_text' => 'A social piece should work on its own, while remaining recognisably part of the brand. Format, timing, message and context shape what the audience sees and how it can respond.',
				'expertise_scope_eyebrow' => 'Capabilities',
				'expertise_scope_title' => 'What we do',
				'expertise_scope_intro' => 'Adapt the idea to the way people use the channel',
				'expertise_services' => array(
					array(
						'title' => 'Social strategy',
						'text' => 'Clarify the role of social channels and their editorial direction.',
					),
					array(
						'title' => 'Editorial planning',
						'text' => 'Define themes, formats and a coherent content rhythm.',
					),
					array(
						'title' => 'Social creative',
						'text' => 'Develop channel-appropriate visual and narrative assets.',
					),
					array(
						'title' => 'Creator collaborations',
						'text' => 'Develop content with creators where relevant to the campaign.',
					),
				),
				'expertise_featured_eyebrow' => 'Selected work',
				'expertise_featured_title' => '',
				'expertise_featured_text' => 'The campaign expresses trust and female empowerment through film and adaptations for social channels. The social executions show how a consistent idea can be translated across formats.',
				'expertise_featured_label' => 'Trust Is Everything / approved social adaptation',
				'expertise_row_layout' => 'social',
				'expertise_row_one_label' => 'Vertical social asset / original format',
				'expertise_row_two_label' => 'Second native-format asset / original format',
				'expertise_row_title' => 'One campaign, different formats',
				'expertise_row_text' => 'A consistent idea can take different forms according to the channel and the context in which it is experienced.',
				'expertise_related_title' => 'Connected expertise',
			),
			'case' => 'trust-is-everything',
			'related' => array(
				'content',
				'advertising',
			),
		),
		array(
			'slug' => 'content',
			'title' => 'Content',
			'order' => 4,
			'fields' => array(
				'expertise_eyebrow' => 'Expertise',
				'expertise_summary' => 'Content makes a brand’s ideas tangible. We connect the message, the audience and the right format, turning a strategic direction into stories and assets that can live across different channels.',
				'expertise_card_text' => 'Turn brand ideas into stories, films, editorial and visual assets.',
				'expertise_hero_label' => 'Content production / approved editorial or film frames',
				'expertise_pov_title' => 'Give ideas a form people can engage with.',
				'expertise_pov_text' => 'The format follows the communication challenge. A film, editorial piece or series of smaller assets should each do a clear job, with a consistent voice and a reason to exist.',
				'expertise_scope_eyebrow' => 'Capabilities',
				'expertise_scope_title' => 'What we do',
				'expertise_scope_intro' => 'Start with what the audience needs to understand',
				'expertise_services' => array(
					array(
						'title' => 'Content strategy',
						'text' => 'Define themes, formats and the purpose of the content.',
					),
					array(
						'title' => 'Editorial & copywriting',
						'text' => 'Shape the message into clear, engaging language.',
					),
					array(
						'title' => 'Audiovisual content',
						'text' => 'Develop scripts, films and moving-image assets.',
					),
					array(
						'title' => 'Visual content',
						'text' => 'Create imagery and adaptable assets for different channels.',
					),
				),
				'expertise_featured_eyebrow' => 'Selected work',
				'expertise_featured_title' => '',
				'expertise_featured_text' => 'The campaign includes recipe-related material and content with food influencers, extending its story into formats suited to the audience’s interests.',
				'expertise_featured_label' => 'Father’s Day / World Cup — content with food influencers',
				'expertise_row_layout' => 'pair',
				'expertise_row_one_label' => 'Recipe content / approved example',
				'expertise_row_two_label' => 'Creator content / approved frame or asset',
				'expertise_row_title' => '',
				'expertise_row_text' => '',
				'expertise_related_title' => 'Connected expertise',
			),
			'case' => 'fathers-day-world-cup',
			'related' => array(
				'social-media',
				'branding',
			),
		),
		array(
			'slug' => 'performance',
			'title' => 'Performance',
			'order' => 5,
			'fields' => array(
				'expertise_eyebrow' => 'Expertise',
				'expertise_summary' => 'Performance begins with a defined objective and a reliable way to evaluate it. The focus is not on reporting numbers alone, but on connecting evidence to the decisions that improve the work.',
				'expertise_card_text' => 'Connect measurement, learning and optimisation to meaningful business objectives.',
				'expertise_hero_label' => 'Performance evidence / approved anonymised reporting or dashboard',
				'expertise_pov_title' => 'Make every decision accountable.',
				'expertise_pov_text' => 'A useful performance approach makes the relationship between objective, intervention and outcome visible. Establishing a baseline and evaluating changes over time helps distinguish meaningful improvement from activity alone.',
				'expertise_scope_eyebrow' => 'Capabilities',
				'expertise_scope_title' => 'What we do',
				'expertise_scope_intro' => 'Measure what matters. Learn what changes it.',
				'expertise_services' => array(
					array(
						'title' => 'Objectives & measurement',
						'text' => 'Define success indicators, baselines and measurement sources.',
					),
					array(
						'title' => 'Media & conversion analysis',
						'text' => 'Assess how channel and journey performance relate to the objective.',
					),
					array(
						'title' => 'Testing & optimisation',
						'text' => 'Use evidence to prioritise and evaluate changes.',
					),
					array(
						'title' => 'Reporting & insights',
						'text' => 'Translate results into clear conclusions and next steps.',
					),
				),
				'expertise_featured_eyebrow' => 'Selected work / pending',
				'expertise_featured_title' => 'Featured case — to be selected',
				'expertise_featured_text' => '[Case summary pending — Select a project that documents the objective, baseline, optimisation decisions and measured results. Published campaign metrics alone do not establish responsibility for performance management.]',
				'expertise_featured_label' => 'Approved performance case / real reporting visual',
				'expertise_row_layout' => 'pair',
				'expertise_row_one_label' => 'Verified objective and baseline / evidence pending',
				'expertise_row_two_label' => 'Verified intervention and result / evidence pending',
				'expertise_row_title' => '',
				'expertise_row_text' => '',
				'expertise_related_title' => 'Connected expertise',
			),
			'case' => '',
			'related' => array(
				'digital-marketing',
				'data-ai',
			),
		),
		array(
			'slug' => 'product-technology',
			'title' => 'Product & Technology',
			'order' => 6,
			'fields' => array(
				'expertise_eyebrow' => 'Expertise',
				'expertise_summary' => 'A digital product should make a complex task easier, not add another layer of complexity. We bring together the needs of the user, the objectives of the business and the technology required to deliver the experience.',
				'expertise_card_text' => 'Design useful digital experiences, products and technology around real needs.',
				'expertise_hero_label' => 'Digital product / approved interface on desktop and mobile',
				'expertise_pov_title' => 'Build experiences that work.',
				'expertise_pov_text' => 'Product decisions should be grounded in the problem the experience needs to solve. Information architecture, interaction, visual design and implementation work together to create a usable solution.',
				'expertise_scope_eyebrow' => 'Capabilities',
				'expertise_scope_title' => 'What we do',
				'expertise_scope_intro' => 'Make the experience useful before making it complex',
				'expertise_services' => array(
					array(
						'title' => 'Product discovery & definition',
						'text' => 'Understand the problem, users and requirements.',
					),
					array(
						'title' => 'UX & UI design',
						'text' => 'Design the journey, structure and interaction of the product.',
					),
					array(
						'title' => 'Prototyping',
						'text' => 'Make design decisions tangible and testable.',
					),
					array(
						'title' => 'Development & integration',
						'text' => 'Build and connect the experience within the confirmed technical scope.',
					),
				),
				'expertise_featured_eyebrow' => 'Selected work / pending',
				'expertise_featured_title' => 'Featured case — to be selected',
				'expertise_featured_text' => '[Case summary pending — Sapore, Porto do Açu, Plastlabor and Fórmula Enel are candidates from the current portfolio. Select one once the design and implementation responsibilities are confirmed, with real screens and an explanation of the user problem.]',
				'expertise_featured_label' => 'Approved product case / functional interface',
				'expertise_row_layout' => 'wide',
				'expertise_row_one_label' => 'Desktop interface / actual screen',
				'expertise_row_two_label' => 'Mobile or interaction detail / actual screen',
				'expertise_row_title' => '',
				'expertise_row_text' => '',
				'expertise_related_title' => 'Connected expertise',
			),
			'case' => '',
			'related' => array(
				'branding',
				'data-ai',
			),
		),
		array(
			'slug' => 'data-ai',
			'title' => 'Data & AI',
			'order' => 7,
			'fields' => array(
				'expertise_eyebrow' => 'Expertise',
				'expertise_summary' => 'Data and AI are most useful when they address a real problem. The value comes from connecting the right information, a clear objective and technology with human judgement.',
				'expertise_card_text' => 'Turn data and AI into practical, responsible solutions for specific business challenges.',
				'expertise_hero_label' => 'Data or AI application / approved real workflow or interface',
				'expertise_pov_title' => 'Put intelligence to work.',
				'expertise_pov_text' => 'A meaningful application starts with the task and the information available. The role of the data, the technology and human decision-making should be clear, alongside the limitations of the solution.',
				'expertise_scope_eyebrow' => 'Capabilities',
				'expertise_scope_title' => 'What we do',
				'expertise_scope_intro' => 'From a defined problem to a demonstrable application',
				'expertise_services' => array(
					array(
						'title' => 'Problem & data assessment',
						'text' => 'Identify the task, usable inputs and constraints.',
					),
					array(
						'title' => 'Data-informed solutions',
						'text' => 'Use relevant information to support decisions and experiences.',
					),
					array(
						'title' => 'AI applications & automation',
						'text' => 'Explore and implement suitable applications within a validated scope.',
					),
					array(
						'title' => 'Evaluation & human oversight',
						'text' => 'Assess outputs, limitations and the role of human review.',
					),
				),
				'expertise_featured_eyebrow' => 'Selected work / pending',
				'expertise_featured_title' => 'Featured case — to be selected',
				'expertise_featured_text' => '[Case summary pending — Select a real application with permission to demonstrate the inputs, the transformation, the role of AI and the measurable or observable outcome. Do not present a simulated product as a completed project.]',
				'expertise_featured_label' => 'Approved AI or data case / actual application',
				'expertise_row_layout' => 'pair',
				'expertise_row_one_label' => 'Real input and workflow / authorised illustration',
				'expertise_row_two_label' => 'Real output or interface / authorised demonstration',
				'expertise_row_title' => '',
				'expertise_row_text' => '',
				'expertise_related_title' => 'Connected expertise',
			),
			'case' => '',
			'related' => array(
				'product-technology',
				'performance',
			),
		),
	);
}

/**
 * Our team page.
 *
 * @return array<string, mixed>
 */
function tc10_starter_team() {
	return array(
		'title' => 'Our team',
		'fields' => array(
			'team_eyebrow' => 'About us',
			'team_summary' => 'Direct access to the people shaping the work. Different disciplines come together around the same challenge, combining creative thinking, strategy and technology.',
			'team_section_title' => 'Experience At The Top.',
			'team_lead' => 'Meet the professionals who participate directly in the decisions and execution of our work.',
			'team_profiles' => array(
				array(
					'name' => '[Name]',
					'role' => '[Confirmed role]',
					'bio' => '[Short biography: relevant professional experience, areas of expertise and role in client projects. Add verified background and credentials where relevant.]',
				),
				array(
					'name' => '[Name]',
					'role' => '[Confirmed role]',
					'bio' => '[Short biography: relevant professional experience, areas of expertise and role in client projects. Add verified background and credentials where relevant.]',
				),
				array(
					'name' => '[Name]',
					'role' => '[Confirmed role]',
					'bio' => '[Short biography: relevant professional experience, areas of expertise and role in client projects. Add verified background and credentials where relevant.]',
				),
				array(
					'name' => '[Name]',
					'role' => '[Confirmed role]',
					'bio' => '[Short biography: relevant professional experience, areas of expertise and role in client projects. Add verified background and credentials where relevant.]',
				),
				array(
					'name' => '[Name]',
					'role' => '[Confirmed role]',
					'bio' => '[Short biography: relevant professional experience, areas of expertise and role in client projects. Add verified background and credentials where relevant.]',
				),
				array(
					'name' => '[Name]',
					'role' => '[Confirmed role]',
					'bio' => '[Short biography: relevant professional experience, areas of expertise and role in client projects. Add verified background and credentials where relevant.]',
				),
				array(
					'name' => '[Name]',
					'role' => '[Confirmed role]',
					'bio' => '[Short biography: relevant professional experience, areas of expertise and role in client projects. Add verified background and credentials where relevant.]',
				),
				array(
					'name' => '[Name]',
					'role' => '[Confirmed role]',
					'bio' => '[Short biography: relevant professional experience, areas of expertise and role in client projects. Add verified background and credentials where relevant.]',
				),
			),
			'team_work_eyebrow' => 'Working together',
			'team_work_title' => 'Many Skills. One Vision.',
			'team_work_text' => 'Strategy, creativity and technology come together through shared decisions. The client should have a clear view of who contributes to the work and how the disciplines connect.',
			'team_work_link_text' => 'Explore our expertise',
			'team_work_one_label' => 'Documentary photograph / collaborative work',
			'team_work_two_label' => 'Documentary photograph / project discussion',
		),
	);
}
