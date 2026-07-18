<?php
/**
 * Process section
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$aleodata_steps = array(
	array(
		'num'   => '1',
		'title' => 'Découverte & Stratégie',
		'desc'  => 'On écoute, on analyse vos besoins et on définit une feuille de route claire.',
	),
	array(
		'num'   => '2',
		'title' => 'Design & Conception',
		'desc'  => 'Prototypes et wireframes pour valider l\'approche avant le développement.',
	),
	array(
		'num'   => '3',
		'title' => 'Développement & Intégration',
		'desc'  => 'Code de qualité production avec tests, déploiement et documentation.',
	),
	array(
		'num'   => '4',
		'title' => 'Lancement & Itération',
		'desc'  => 'Mise en live, monitoring et améliorations continues basées sur vos retours.',
	),
);
?>
<section id="process" class="section">
	<div class="wrap">
		<div class="section-head">
			<h2>Notre processus</h2>
			<p class="muted">Une approche structurée et collaborative du démarrage à la livraison.</p>
		</div>

		<div class="grid grid-2">
			<?php foreach ( $aleodata_steps as $step ) : ?>
				<div class="card">
					<span class="step-num"><?php echo esc_html( $step['num'] ); ?></span>
					<h3><?php echo esc_html( $step['title'] ); ?></h3>
					<p class="muted"><?php echo esc_html( $step['desc'] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>

		<div class="card why-card">
			<h3>Pourquoi ALEODATA ?</h3>
			<ul class="check-list">
				<li>Expertise IA &amp; développement web moderne</li>
				<li>Délais respectés et transparence totale</li>
				<li>Support long terme inclus</li>
				<li>Tarification claire, sans surprise</li>
			</ul>
		</div>
	</div>
</section>
