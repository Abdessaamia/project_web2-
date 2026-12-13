</main>
<footer class="pied">
    <p class="logo">Patrimoine</p>
    <p>Mini-projet Développement Web 2, FST Fès</p>
    <p><a href="<?= $base ?>export.php">Exporter le catalogue en XML</a> | <a href="<?= $base ?>export_json.php">Exporter en JSON</a></p>
</footer>
<div class="lightbox" id="lightbox">
    <img id="lb-image" src="<?= $base ?>images/default.jpg" alt="">
    <p id="lb-legende"></p>
    <div>
        <button id="lb-prec">Précédente</button>
        <button id="lb-fermer">Fermer</button>
        <button id="lb-suiv">Suivante</button>
    </div>
</div>
<script src="<?= $base ?>js/script.js"></script>
</body>
</html>
