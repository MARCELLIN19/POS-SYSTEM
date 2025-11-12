<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Data Table </title>
    <meta content="" name="description">
    <meta content="Author" name="MJ Maraz">
    <link href="assets/images/favicon.png" rel="icon">
    <link href="assets/images/favicon.png" rel="apple-touch-icon">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <!-- ========================================================= -->


    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/datatables.min.css">
   






</head>
<!-- =============== Design & Develop By = MJ MARAZ   ====================== -->

<body>
    <header class="header_part">
        <img src="assets/images/logo.png" alt="" class="img-fluid">
        
    </header>
    <!-- =======  Data-Table  = Start  ========================== -->
    <?php if($section == 'table'):?>
        
    <div>
	<form class="row float-end" class="no-print">
			<div class="col">
				<label for="start">Date debut:</label>
				<input class="form-control" id="start" type="date" name="start" value="<?=!empty($_GET['start']) ? $_GET['start']:''?>">
			</div>
			<div class="col">
				<label for="end">Date fin:</label>
				<input class="form-control" id="end" type="date" name="end" value="<?=!empty($_GET['end']) ? $_GET['end']:''?>">
			</div>
			<div class="col">
				<label for="limit">ligne:</label>
				<input style="max-width: 80px" class="form-control" id="limit" type="number" min="1" name="limit" value="<?=!empty($_GET['limit']) ? $_GET['limit']:'20'?>">
			</div>
			
			<button style="max-width:50px" class="btn col btn-primary btn-sm">Go <i class="fa fa-chevron-right"></i></button>
			<input type="hidden" name="pg" value="admin">
			<input type="hidden" name="tab" value="sales">
	</form>
	<div class="clearfix" ></div>
</div><br>
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="data_table">
                    <table id="example" class="table table-striped table-bordered">
                        <thead class="table-dark">

                      
                            <tr class="table-primary">
                                <th>Barcode</th>
                                <th>Facture</th>
                                <th>Nom produit</th>
                            
                                <th>Quantite</th>
                                <th>prix unitaire</th>
                                <th>Total</th>
                                <th>Effectuer par</th>
                                <th>date</th>
                              
                            </tr>
                        </thead>
                      
                        <tbody>
                        <?php if (!empty($sales)):?>
                            <?php foreach ($sales as $sale):?>
                            <tr>
                                <td><?=esc($sale['barcode'])?></td>
                                <td><?=esc($sale['receipt_no'])?></td>
                                <td><?=esc($sale['description'])?></td>
                                <td><?=esc($sale['qty'])?></td>
                                <td><?=esc($sale['amount'])?></td>
                                <td><?=esc($sale['total'])?></td>
                                <?php 
					$cashier = get_user_by_id($sale['user_id']);
					if(empty($cashier)){
						$name = "Unknown";
						$namelink = "#";
					}else{
						$name = $cashier['username'];
						$namelink = "index.php?pg=profile&id=".$cashier['id'];
					}
				?>
                                <td>
                                <a href="<?=$namelink?>">
						<?=esc($name)?>
					</a>
                         </td>
				<td><?=date("jS M, Y",strtotime($sale['date']))?></td>

                            </tr>
                    
                        </tbody>
                              
              <?php endforeach;?>
                      <?php endif;?>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <?php endif;?>
    <!-- =======  Data-Table  = End  ===================== -->
    <!-- ============ Java Script Files  ================== -->


    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/jquery-3.6.0.min.js"></script>
    <script src="assets/js/datatables.min.js"></script>
    <script src="assets/js/pdfmake.min.js"></script>
    <script src="assets/js/vfs_fonts.js"></script>
    <script src="assets/js/custom.js"></script>




</body>

</html>
