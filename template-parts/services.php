<?php
/**
 * Services section
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$aleodata_services = array(
	array(
		'icon'  => '🤖',
		'title' => 'Agents IA & Chatbots',
		'desc'  => "Développement d'agents IA conversationnels pour l'automatisation, le support client et la génération de leads.",
	),
	array(
		'icon'  => '🌐',
		'title' => 'Apps Web Sur Mesure',
		'desc'  => 'Applications React, Vue ou Node.js conçues pour vos workflows uniques avec UX/UI soignée.',
	),
	array(
		'icon'  => '🔗',
		'title' => 'Intégrations & APIs',
		'desc'  => 'Connexion de vos outils existants (Zapier, Make, APIs custom) pour orchestrer vos processus.',
	),
	array(
		'icon'  => '⚙️',
		'title' => 'Automatisation RPA',
		'desc'  => 'Scripts et workflows pour automatiser les tâches répétitives et libérer du temps à votre équipe.',
	),
	array(
		'icon'  => '📊',
		'title' => 'Analyse & Stratégie IA',
		'desc'  => 'Audit de vos besoins en IA et recommandations personnalisées pour accélérer votre transformation.',
	),
	array(
		'icon'  => '🛠️',
		'title' => 'Maintenance & Support',
		'desc'  => 'Suivi continu, mises à jour et support technique pour vos solutions en production.',
	),
);
?>
<section id="services" class="section">
	<div class="wrap">
		<div class="section-head">
			<h2>Nos services IA et développement</h2>
			<p class="muted">De la stratégie à la livraison, nous accompagnons chaque étape de votre projet.</p>
		</div>

		<div class="grid grid-3">
			<?php foreach ( $aleodata_services as $service ) : ?>
				<div class="card service-card">
					<div class="service-icon"><?php echo esc_html( $service['icon'] ); ?></div>
					<h3><?php echo esc_html( $service['title'] ); ?></h3>
					<p class="muted"><?php echo esc_html( $service['desc'] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
