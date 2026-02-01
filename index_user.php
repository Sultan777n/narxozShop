<div class="row row-cols-3">

  <?php
    foreach($items as $item){
  ?> 
      <div class="col-md-6 card" style="width: 18rem;">
        <img src="..." class="card-img-top" alt="...">
        <div class="card-body">
          <h5 class="card-title"><?=$item['name']?></h5>
          <p class="card-text"><?=$item['price']?></p>
          <p class="card-text"><?=$item['amount']?></p>
          <p class="card-text"><?=substr_replace($item['details'], '...', 60)?></p>
          <a href="details_user.php?item_id=<?=$item['id']?>" class="btn btn-primary">Show more</a>
        </div>
      </div>
   
  <?php 
    }
  ?> 
</div> 