<?php
$this->load->view('common/header');
include 'book_menu.php';
?>
<style>

.dataTables_filter input {
   color: black;
}
</style>

<div id="content" class="box box-primary box-custom-0">
<div class="panel-body">   

	
	<div class="tableList">		
		<form action="<?php echo SITE_ROOT_URL.$module_action; ?>" id="add_discard_frm" method="post" accept-charset="utf-8">
		<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

		<?php $this->load->view('common/form_heading_msg'); ?> 
		<div class="row" style="margin-bottom: 21px;">
			<div class="col-md-6 col-md-offset-3">
				<div class="input-group">
					<input name="accession_no" class="form-control" placeholder="Enter Accessession No." type="text" id="BookDetailBarCode">                      
					<span class="input-group-btn">
						<input name="submit" class="btn btn-success" name="submit" type="submit" value="Add Discard">
					</span>
				</div>
			</div>
		</div>
	</form>
		<div class="rows">
			<table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0" id="book-list">
				<thead>
					<tr class="headrow">
						<th>S.N.</th>
						<th>Accession No</th>
						<th>MFN</th>
						<th>ISBN</th>
						<th>Name</th>
						<th>Publisher</th>
						<th>Author</th>

					</tr>
				</thead>
				<tbody></tbody>
			</table>
		</div>		
	</div>
</div>
</div>
<?php
$this->load->view('common/footer');
?>


<script type="text/javascript">
 
var table;
 
$(document).ready(function() {
 
    //datatables
    table = $('#book-list').DataTable({ 
 
        "processing": true, //Feature control the processing indicator.
        "serverSide": true, //Feature control DataTables' server-side processing mode.
        "order": [], //Initial no order.
 
        // Load data for the table's content from an Ajax source
        "ajax": {
            "url": "<?php echo SITE_ROOT_URL('book/getdiscardbook')?>",
            "type": "POST"
        },
 
        //Set column definition initialisation properties.
        "columnDefs": [
        { 
            "targets": [0], //first column / numbering column
            "orderable": false, //set not orderable
        },
        ],
 
    });
 
});
</script>
