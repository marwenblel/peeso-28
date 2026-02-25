<?php
$modules = $info['modules'];
$seance = $info['seance'];


$role = $this->session->userdata()['logged']['type'];;

?>
<div class="scc__wrap">
    <div class="scc__info">

        <h5> <span style="font-weight: 700;"> Modules :</span></h5>
    </div>
    <?php
    if ($role != 'Etudiant') {
    ?>
        <div class="scc__meta">
            <button onclick="ajouterModule(<?= $seance['id'] ?>)" class="question"> Ajouter Module</span></button>
        </div>
    <?php
    }

    ?>
</div>
<?php
foreach ($modules as $m) {

?>
    <div>
        <div class="activity-title" style="display: flex;align-items: center;gap:10px">
            <?= $m['titre'] ?>
            <?php
            if ($role != 'Etudiant') {
            ?>
                <button onclick="updateModule(<?= $m['id'] ?>,<?= $m['seance_id'] ?>)" class="action-button btn btn-success" style="
                                                    width: 30px;
                                                    height: 30px;
                                                ">
                    <i class="icofont-edit-alt"></i>
                </button>
            <?php
            }
            ?>
        </div>
        <div class="activity-file">
            <img style="max-width: 100%;" src="<?= base_url('public/new/img/thumbnails/document-thumbnail.png') ?>" alt="">
            <div class="activity-file-action">
                <a download="<?= $m['document'] ?>" href="<?= base_url('assets/assets/images/' . $m['document']) ?>" style="font-size: 1rem;color: var(--greencolor2);">
                    <i class="icofont-download"></i>
                </a>
            </div>
        </div>
    </div>
<?php

}
?>