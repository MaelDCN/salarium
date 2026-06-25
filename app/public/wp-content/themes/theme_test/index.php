<?php get_header(); ?>

    <main>
        <!-- Breadcrumb + titre + sous-titre -->
        <section class="intro">
            <p class="step">• OUTIL · CALCULATEUR</p>
            <h1>Convertissez votre <em>salaire brut en net</em>, en un coup d'œil.</h1>
            <p class="intro-subtitle">Saisissez un montant dans l'un ou l'autre champ — la conversion se fait automatiquement, selon votre statut et la période choisie.</p>
        </section>

        <?php echo do_shortcode('[salary_calculator]'); ?>
        
            
        <p class="disclaimer">
            <span class="fa-solid fa-circle-info"></span>
            Estimation à titre indicatif, basée sur un taux moyen de cotisations salariales (22 % non-cadre, 25 % cadre). Le montant réel dépend de votre convention collective, primes, mutuelle et avantages.
        </p>
    </main>
    
<?php get_footer(); ?>