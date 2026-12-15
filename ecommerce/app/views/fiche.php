<?php
$prix = (float) $produit['prix'];
?>
<section class="section" id="fiche">
    <div class="container">
        <div class="row">

            <div class="col-lg-6">
                <div class="thumb">
                    <img src="<?= htmlspecialchars(photo_url($produit['photo'])) ?>" alt="<?= htmlspecialchars($produit['nom']) ?>">
                </div>
            </div>

            <div class="col-lg-6">
                <div class="right-content">
                    <p class="text-muted mb-1">
                        <a href="/categorie/<?= (int) $produit['categorie_id'] ?>"><?= htmlspecialchars($produit['categorie']) ?></a>
                    </p>
                    <h4><?= htmlspecialchars($produit['nom']) ?></h4>

                    <span class="price">$<?= number_format($prix, 2) ?></span>

                    <ul class="stars">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <li><i class="fa fa-star<?= $i <= (int) $produit['note'] ? '' : '-o' ?>"></i></li>
                        <?php endfor; ?>
                    </ul>

                    <p class="mt-3"><?= nl2br(htmlspecialchars($produit['description'] ?? '')) ?></p>

                    <div class="quantity-wrapper d-flex align-items-center gap-2 my-3">
                        <button type="button" id="btn-moins" class="btn btn-outline-secondary btn-sm">-</button>
                        <input type="number" id="qte" value="1" min="1" class="form-control" style="width: 80px;">
                        <button type="button" id="btn-plus" class="btn btn-outline-secondary btn-sm">+</button>
                    </div>

                    <p>Total : <strong>$<span id="total" data-prix="<?= $prix ?>"><?= number_format($prix, 2) ?></span></strong></p>

                    <div class="main-border-button">
                        <a href="/categorie/<?= (int) $produit['categorie_id'] ?>">Retour à la liste</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<script>
    (function () {
        var qte = document.getElementById('qte');
        var total = document.getElementById('total');
        var prix = parseFloat(total.dataset.prix);

        function maj() {
            var n = Math.max(1, parseInt(qte.value, 10) || 1);
            qte.value = n;
            total.textContent = (n * prix).toFixed(2);
        }

        document.getElementById('btn-moins').addEventListener('click', function () {
            qte.value = (parseInt(qte.value, 10) || 1) - 1;
            maj();
        });
        document.getElementById('btn-plus').addEventListener('click', function () {
            qte.value = (parseInt(qte.value, 10) || 1) + 1;
            maj();
        });
        qte.addEventListener('input', maj);
    })();
</script>