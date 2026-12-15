<<<<<<< Updated upstream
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
=======
<!-- ***** Page Heading Start ***** -->
<div class="page-heading" id="top">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="inner-content">
                    <h2><?= htmlspecialchars($produit['nom']) ?></h2>
                    <span>Fiche produit</span>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- ***** Page Heading End ***** -->

<!-- ***** Product Area Starts ***** -->
<section class="section" id="product">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="left-images">
                    <img src="/assets/images/<?= htmlspecialchars($produit['photo']) ?>"
                         alt="<?= htmlspecialchars($produit['nom']) ?>">
                </div>
            </div>

            <div class="col-lg-4">
                <div class="right-content">
                    <h4><?= htmlspecialchars($produit['nom']) ?></h4>
                    <span class="price">$<?= number_format((float) $produit['prix'], 2) ?></span>
>>>>>>> Stashed changes

                    <ul class="stars">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <li><i class="fa fa-star<?= $i <= (int) $produit['note'] ? '' : '-o' ?>"></i></li>
                        <?php endfor; ?>
                    </ul>

<<<<<<< Updated upstream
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
=======
                    <span><?= nl2br(htmlspecialchars($produit['description'] ?? '')) ?></span>

                    <div class="quantity-content">
                        <div class="left-content">
                            <h6>No. of Orders</h6>
                        </div>
                        <div class="right-content">
                            <div class="quantity buttons_added">
                                <input type="button" value="-" class="minus"><input type="number" step="1" min="1" name="quantity" id="qty" value="1" title="Qty" class="input-text qty text" size="4"><input type="button" value="+" class="plus">
                            </div>
                        </div>
                    </div>

                    <div class="total">
                        <h4 id="total" data-prix="<?= htmlspecialchars((string) $produit['prix']) ?>">
                            Total: $<?= number_format((float) $produit['prix'], 2) ?>
                        </h4>
                        <div class="main-border-button"><a href="#">Add To Cart</a></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ***** Product Area Ends ***** -->

<script>
    // Recalcule le total quand la quantité change
    (function () {
        var bloc = document.querySelector('#product .quantity');
        var qty = document.getElementById('qty');
        var total = document.getElementById('total');
        var prix = parseFloat(total.dataset.prix);

        function majTotal() {
            var n = parseInt(qty.value, 10);
            if (isNaN(n) || n < 1) n = 1;
            total.textContent = 'Total: $' + (prix * n).toFixed(2);
        }

        // setTimeout : laisse quantity.js mettre à jour la valeur avant le calcul
        bloc.addEventListener('click', function () { setTimeout(majTotal, 0); });
        qty.addEventListener('input', majTotal);
>>>>>>> Stashed changes
    })();
</script>