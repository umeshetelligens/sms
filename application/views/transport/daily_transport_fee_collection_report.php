<?php
$this->load->view('common/header');
?>

<div id="content"  ng-controller="TransportFeeDailyCollectionReportController">
	
	<?php
    $this->load->view('common/form_heading_msg');
    $this->load->view('common/search');
    ?>
<script type="text/javascript">
var arrFilters=<?php echo json_encode($arrFilterSelected); ?>;
</script>
<div>&nbsp;</div>
    <div class="tableList">
    <table class="table table-striped table-bordered jambo_table" align="center" cellspacing="1" cellpadding="2" border="0">
    <thead><tr class="headrow">
	<td>S.N.</td>
	<td>Date</td>
    <td>Amount</td>
	</tr>
	</thead>
	<?php
	if(!empty ($data_records) && is_array($data_records) && count($data_records)>0)
	{
			$counter=$current_page;
            
            //$counter=0; 
            $i=-1;
            foreach($data_records as $row){
				$counter++;$i++;
				if($counter%2==0){
                    $rowClass="row1";$rawHeadClass='row2';
                    $rowEvenClass="row2";$rowOddClass="row1";
                }else {
                    $rowClass="row2";
                    $rawHeadClass='row1';
                    $rowEvenClass="row1";$rowOddClass="row2";
                }
                $objId='obj'.strtotime($row['paymentReceivedDate']);


				?>
				<tr class="<?php echo $rowClass; ?>">
				<td><?php echo $counter; ?></td>
                <td width="800px"><?php 
                    
                    echo '<strong class="dayBookDate btn btn-xs btn-primary" ng-click="getVehicleFeeDetail('.$row['acedemicYearId'].',\''.strtotime($row['paymentReceivedDate']).'\','.$i.')"><i class="fa fa-eye"></i> '.mdate($date_string,strtotime($row['paymentReceivedDate'])).'</strong>'; ?>
                    <?php
                    //echo ' ('.$row['acedemicYearName'].')';
                    echo ' <img style="display:none" id="vehicleLoderImg'.strtotime($row['paymentReceivedDate']).'" src="/public/images/ajax-loader.gif" />';

                    ?>
                    <div id="vehicle<?php echo strtotime($row['paymentReceivedDate']); ?>" style="display:none">
                        <table class="table table-striped table-bordered jambo_table" align="center" width="100%" cellspacing="1" cellpadding="2" border="0">
                            <tr class="<?php echo $rawHeadClass; ?>">
                                <td><b>S.N.</b></td>
                                <td><b>Vehicle</b></td>
                                <td><b>Amount</b></td>
                            </tr>
                            <tr ng-repeat="vehicleDetails in dateFeesVehiclesDetails[<?php echo $i; ?>]" ng-class-odd="'<?php echo $rowOddClass; ?>'" ng-class-even="'<?php echo $rowEvenClass; ?>'">
                                <td>{{vehicleDetails.sNo}}</td>
                                <td> <strong class="dayBookDate btn btn-xs btn-info" ng-click="getVehiclesRouteFeeDetails(vehicleDetails.acedemicYearId, vehicleDetails.vehicleId, vehicleDetails.dayBookStrDateTime, vehicleDetails.parentRowIndex, vehicleDetails.objectIndex)"><i class="fa fa-eye"></i> {{vehicleDetails.name}}

                                </strong>
                                    <img style="display:none" id="vehicleRouteDetailsImg{{vehicleDetails.vehicleId}}{{vehicleDetails.dayBookStrDateTime}}" src="/public/images/ajax-loader.gif" />
                                    <div id="vehicleRouteDetails{{vehicleDetails.vehicleId}}{{vehicleDetails.dayBookStrDateTime}}" style="display:none">
                                        <table class="table table-striped table-bordered jambo_table" align="center" width="100%" cellspacing="1" cellpadding="2" border="0">
                                            <tr ng-class-odd="'<?php echo $rowEvenClass; ?>'" ng-class-even="'<?php echo $rowOddClass; ?>'">
                                                <td><b>S.N.</b></td>
                                                <td><b>Route</b></td>
                                                <td><b>Amount</b></td>
                                            </tr>
                                            <tr ng-repeat="vehicleRouteDetails in dateFeesVehicleRouteDetails[<?php echo $i; ?>][vehicleDetails.objectIndex]" ng-class-odd="'<?php echo $rowOddClass; ?>'" ng-class-even="'<?php echo $rowEvenClass; ?>'">
                                                <td>{{vehicleRouteDetails.sNo}}</td>
                                                <td>
                                                    <strong class="dayBookDate btn btn-xs btn-primary" ng-click="getVehiclesRoutePickPointFeeDetails(vehicleDetails.acedemicYearId, vehicleDetails.vehicleId,vehicleRouteDetails.routeId ,vehicleDetails.dayBookStrDateTime, vehicleDetails.parentRowIndex, vehicleDetails.objectIndex, vehicleRouteDetails.objectIndex)"><i class="fa fa-eye"></i> {{vehicleRouteDetails.name}}

                                                    </strong>
                                                    <img style="display:none" id="vehicleRoutePickUpPointDetailsImg{{vehicleDetails.vehicleId}}{{vehicleRouteDetails.routeId}}{{vehicleDetails.dayBookStrDateTime}}" src="/public/images/ajax-loader.gif" />

                                                    <div id="vehicleRoutePickUpPointDetails{{vehicleDetails.vehicleId}}{{vehicleRouteDetails.routeId}}{{vehicleDetails.dayBookStrDateTime}}" style="display:none">
                                                        <table class="table table-striped table-bordered jambo_table" align="center" width="100%" cellspacing="1" cellpadding="2" border="0">
                                                            <tr ng-class-odd="'<?php echo $rowEvenClass; ?>'" ng-class-even="'<?php echo $rowOddClass; ?>'">
                                                                <td><b>S.N.</b></td>
                                                                <td><b>Pick-up Point</b></td>
                                                                <td><b>Amount</b></td>
                                                            </tr>

                                                             <tr ng-repeat="vehicleRoutePPDetails in dateFeesVehicleRoutePickPointDetails[<?php echo $i; ?>][vehicleDetails.objectIndex][vehicleRouteDetails.objectIndex]" ng-class-odd="'<?php echo $rowOddClass; ?>'" ng-class-even="'<?php echo $rowEvenClass; ?>'">
                                                                    <td>{{vehicleRoutePPDetails.sNo}}</td>

                                                                    <td>

                                                                        <strong class="dayBookDate btn btn-xs btn-info" ng-click="getVehiclesRoutePPIntervalFeeDetails(vehicleDetails.acedemicYearId, vehicleDetails.vehicleId,vehicleRouteDetails.routeId ,vehicleRoutePPDetails.pickUpPointId,vehicleDetails.dayBookStrDateTime, vehicleDetails.parentRowIndex, vehicleDetails.objectIndex, vehicleRouteDetails.objectIndex, vehicleRoutePPDetails.objectIndex)"><i class="fa fa-eye"></i> {{vehicleRoutePPDetails.name}}
                                                                        </strong>
                                                                        <img style="display:none" id="vehicleRoutePPIntervalDetailsImg{{vehicleDetails.vehicleId}}{{vehicleRouteDetails.routeId}}{{vehicleRoutePPDetails.pickUpPointId}}{{vehicleDetails.dayBookStrDateTime}}" src="/public/images/ajax-loader.gif" />

                                                                        <div id="vehicleRoutePPIntervalDetails{{vehicleDetails.vehicleId}}{{vehicleRouteDetails.routeId}}{{vehicleRoutePPDetails.pickUpPointId}}{{vehicleDetails.dayBookStrDateTime}}" style="display:none">
                                                                            <table class="table table-striped table-bordered jambo_table" align="center" width="100%" cellspacing="1" cellpadding="2" border="0">
                                                                                <tr ng-class-odd="'<?php echo $rowEvenClass; ?>'" ng-class-even="'<?php echo $rowOddClass; ?>'">
                                                                                    <td><b>S.N.</b></td>
                                                                                    <td><b>Head</b></td>
                                                                                    <td><b>Amount</b></td>
                                                                                </tr>
                                                                                <tr ng-repeat="vehicleRoutePPIntervalDetails in dateFeesVehicleRoutePickPointIntervalDetails[<?php echo $i; ?>][vehicleDetails.objectIndex][vehicleRouteDetails.objectIndex][vehicleRoutePPDetails.objectIndex]" ng-class-odd="'<?php echo $rowOddClass; ?>'" ng-class-even="'<?php echo $rowEvenClass; ?>'">
                                                                                    <td>{{vehicleRoutePPIntervalDetails.sNo}}</td>

                                                                                    <td>

                                                                                        <strong class="dayBookDate btn btn-xs btn-primary" ng-click="getVehiclesRoutePPIntervalStudentFeeDetails(vehicleDetails.acedemicYearId, vehicleDetails.vehicleId,vehicleRouteDetails.routeId ,vehicleRoutePPDetails.pickUpPointId,vehicleRoutePPIntervalDetails.pickUpPointIntervalId,vehicleDetails.dayBookStrDateTime, vehicleDetails.parentRowIndex, vehicleDetails.objectIndex, vehicleRouteDetails.objectIndex, vehicleRoutePPDetails.objectIndex,vehicleRoutePPIntervalDetails.objectIndex)"><i class="fa fa-eye"></i> {{vehicleRoutePPIntervalDetails.name}}
                                                                                        </strong>
                                                                                        <img style="display:none" id="vehicleRoutePPIStudentDetailsImg{{vehicleDetails.vehicleId}}{{vehicleRouteDetails.routeId}}{{vehicleRoutePPDetails.pickUpPointId}}{{vehicleRoutePPIntervalDetails.pickUpPointIntervalId}}{{vehicleDetails.dayBookStrDateTime}}" src="/public/images/ajax-loader.gif" />

                                                                        <div id="vehicleRoutePPIStudentDetails{{vehicleDetails.vehicleId}}{{vehicleRouteDetails.routeId}}{{vehicleRoutePPDetails.pickUpPointId}}{{vehicleRoutePPIntervalDetails.pickUpPointIntervalId}}{{vehicleDetails.dayBookStrDateTime}}" style="display:none">
                                                                            <table class="table table-striped table-bordered jambo_table" align="center" width="100%" cellspacing="1" cellpadding="2" border="0">
                                                                                <tr ng-class-odd="'<?php echo $rowEvenClass; ?>'" ng-class-even="'<?php echo $rowOddClass; ?>'">
                                                                                    <td><b>S.N.</b></td>
                                                                                    <td><b>Student</b></td>
                                                                                    <td><b>Amount</b></td>
                                                                                </tr>
                                                                                <tr ng-repeat="vehicleRoutePPIStudentDetails in dateFeesVehicleRoutePickPointIntervalStudentDetails[<?php echo $i; ?>][vehicleDetails.objectIndex][vehicleRouteDetails.objectIndex][vehicleRoutePPDetails.objectIndex][vehicleRoutePPIntervalDetails.objectIndex]" ng-class-odd="'<?php echo $rowOddClass; ?>'" ng-class-even="'<?php echo $rowEvenClass; ?>'">
                                                                                    <td>{{vehicleRoutePPIStudentDetails.sNo}}</td>

                                                                                    <td>
                                                                                        Name    : {{vehicleRoutePPIStudentDetails.studentName}}<br/>
                                                    S.R. Id : {{vehicleRoutePPIStudentDetails.studentSrId}}<br/>
                                                                                    </td>

                                                                                    <td>Rs.{{vehicleRoutePPIStudentDetails.amount}}</td>
                                                                            </table>
                                                                        </div>
                                                                                    </td>

                                                                                    <td>Rs.{{vehicleRoutePPIntervalDetails.amount}}</td>
                                                                            </table>
                                                                        </div>

                                                                    </td>

                                                                    <td>Rs.{{vehicleRoutePPDetails.amount}}</td>

                                                        </table>
                                                    </div>


                                                </td>
                                                <td>Rs. {{vehicleRouteDetails.amount}}</td>
                                            </tr>
                                        </table>
                                    </div>

                                </td>
                                <td>Rs. {{vehicleDetails.amount}}</td>
                            </tr>
                        </table>
                    </div>

                </td>
                                   
                <td>Rs. <?php echo $row['receiveAmount']; ?></td>                  
				</tr>
                                
                                
				<?php
			}
			
			if($total_records>PER_PAGE_RECORD)
			{
			?>
			<tr>
			<td colspan="4">
			<?php echo $pagelinks; ?>
			</td>
			</tr>
			<?php
			}
	}else {
        ?>
            <tr>
            <td colspan="10" align="center"  style="color:red;">
            <?php echo 'No records found'; ?>
            </td>
            </tr>
            <?php
        }
	?>
       
    </table></div>
</div>
<?php
$this->load->view('common/footer');
?>

