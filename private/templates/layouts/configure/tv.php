<?php
    use anorrl\utilities\Splasher;
    use anorrl\utilities\Utilities;
    
    $image = new Splasher(Utilities::GetFilesArray("public/images/randoms"), false, 'ANORRL$TheTV')->getRandomSplash();
?>
<div class="box" style="margin-top:5px; position:relative">
    <img src="/public/images/randoms/<?= $image ?>" width="226" height="226" style="object-fit: cover;">
    <img src="/public/images/static.gif" width="100%" style="position:absolute; width: 226px; height: 226px; mix-blend-mode: screen; inset: 10px; pointer-events: none;">
</div>