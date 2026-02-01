<div class="container" style="min-height:470px;">
        <div class="row mt-3">
            <div class="col-12">
                <table class="table table-striped">
                    <thead>
                        <tr> 
                            <th>ID</th>
                            <th>Name</th>
                            <th>Price</th>
                            <th>Amount</th>
                            <th>Country</th>
                            <th>Category</th>
                            <th width="10%;">Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $items = getAllItems();
                            if($items!=null){
                                foreach ($items as $item) {
                        ?>
                            <tr>
                                <td><?=$item['id']?></td>
                                <td><?=$item['name']?></td>
                                <td><?=$item['price']?></td>
                                <td><?=$item['amount']?></td>
                                <td><?=$item['country_name']." / ". $item['code']?></td>
                                <td><?=$item['category']?></td>
                                <td><a href="details.php?id=<?=$item['id']?>" class="btn btn-primary btn-sm">Details</a></td>
                            </tr>
                        <?php
                                }
                            }
                            
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>