
<style>
    @media print{
        .hide-column{
            display: none;
        }
    }
</style>


<div class="row">
    <div class="col-md-12">
        <div class="panel panel-filled">

            <div class="panel-body">
                <table id="tableExample3" class="table table-striped table-hover table-responsive-sm">
                    <thead>
                    <tr>
                        <th>Name</th>
                        <th>Passport No.</th>
                        <th>Paid Amount</th>
                        <th>Balance</th>
                        <th>Date Paid</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php $count = 1 ?>
                    <?php foreach($payments->result() as $pay): ?>
                    <tr>
                        <td><a class="system_color_text" href="<?php echo base_url();?>master/recruites/view/<?php echo $recruite['rec_id']; ?>"><?php echo $recruite['first_name']." ".$recruite['last_name']; ?></a></td>
                        <td><?php echo $recruite['passport_number']; ?></td>
                        <td><?php echo number_format($pay->paid_amount, 2); ?></td>
                        <td><?php echo number_format($pay->balance, 2); ?></td>
                        <td><?php echo $pay->date_paid; ?></td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
