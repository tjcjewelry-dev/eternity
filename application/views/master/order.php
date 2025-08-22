<?php
$this->load->view('master/common/header');
$this->load->view('master/common/leftmenu');
$this->load->view('master/common/delete');
?>

<script>
    $("#orders-tab").addClass('active');
</script>

<div class="page-wrapper">
    <div class="content container-fluid">
        <div class="page-header">
            <div class="row">
                <div class="col-sm-10">
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url("master/dashboard"); ?>">Dashboard</a></li>
                        <li class="breadcrumb-item">Orders</li>
                    </ul>
                </div>
            </div>
            <div class="row my-4 filters-wrapper">
                <form id="filters-form" action="#">
                    <div class="filter-container">
                        <select class="form-control filter select-appearance" name="domain">
                            <option value="0">All DOMAINS</option>
                            <?php if($_SESSION['log_role'] == '1') { ?>
                                <option value="1" <?= trim($_GET['domain']) == 1 ? 'selected' : ''; ?>>super admin</option>
                            <?php } ?>
                            <?php if (!empty($domains)) {
                                foreach ($domains as $domain) {
                            ?>
                                    <option value="<?= $domain->id; ?>" <?= trim($_GET['domain']) == trim($domain->id) ? 'selected' : ''; ?>><?= $domain->domainname; ?></option>
                            <?php }
                            } ?>
                        </select>
                    </div>
                    <div class="filter-container">
                        <select class="form-control filter select-appearance" name="orderstatus">
                            <option value="0">All ORDER STATUS</option>
                            <option value="OPEN" <?= strtolower(trim($_GET['orderstatus'])) == 'open' ? 'selected' : ''; ?>>OPEN</option>
                            <option value="CLOSED" <?= strtolower(trim($_GET['orderstatus'])) == 'closed' ? 'selected' : ''; ?>>CLOSED</option>
                        </select>
                    </div>
                    <div class="filter-container">
                        <select class="form-control filter select-appearance" name="completionstatus">
                            <option value="0">All COMPLETION STATUS</option>
                            <?php 
                                if(!empty($completionStatus)) { 
                                    foreach($completionStatus as $cStatus) {
                            ?>
                                <option value="<?= strtoupper($cStatus); ?>" <?= strtolower(trim($_GET['completionstatus'])) == $cStatus ? 'selected' : ''; ?>><?= strtoupper($cStatus); ?></option>
                            <?php }} ?>
                        </select>
                    </div>
                </form>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="responsive-sp-table">
                                <table class="datatable table table-bordered">
                                    <thead>
                                        <tr>
                                            <th width="50" class="tabletitle">Sr</th>
                                            <th class="tabletitle">Order Id</th>
                                            <th class="tabletitle">First Name</th>
                                            <th class="tabletitle">Last Name</th>
                                            <th class="tabletitle">Email</th>
                                            <th class="tabletitle">Contact No.</th>
                                            <th class="tabletitle">Comment</th>
                                            <th class="tabletitle">Domain</th>
                                            <th class="tabletitle">Total Products</th>
                                            <th class="tabletitle">Total Price</th>
                                            <th class="tabletitle">Placed At</th>
                                            <th class="tabletitle" width="100">Order Status</th>
                                            <th class="tabletitle" width="100">Completion Status</th>
                                            <th class="tabletitle" width="100">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($ordersArr)) {
                                            $currentOffset = trim($this->uri->segment(3));
                                            $i = empty($currentOffset) ? 0 : $currentOffset;
                                            foreach ($ordersArr as $order) {
                                                $domainName = strtolower(trim($order->domainname));
                                                $domainName = ($domainName == strtolower(trim($_SESSION['log_domainname']))) ? 'you' : $domainName;

                                                $i++;
                                                $count = $this->db->WHERE(['orderid' => $order->id, 'status' => 1])->get('cartmaster')->num_rows();
                                        ?>
                                                <tr>
                                                    <td><?= $i; ?></td>
                                                    <td><?= $order->id; ?></td>
                                                    <td><?= $order->fname; ?></td>
                                                    <td><?= $order->lname; ?></td>
                                                    <td><?= openssl_decrypt($order->email, CIPHER_ALGORITHM, ALGORITHM_KEY); ?></td>
                                                    <td><?= openssl_decrypt($order->contactno, CIPHER_ALGORITHM, ALGORITHM_KEY); ?></td>
                                                    <td><?= $order->comment; ?></td>
                                                    <td><?= $domainName; ?></td>
                                                    <td><?= $count; ?></td>
                                                    <td><?= $order->totalprice; ?></td>
                                                    <td><?= $order->placed_at; ?></td>
                                                    <td>
                                                        <?= ($order->status == '0') ? "<span class='badge rounded-pill bg-success inv-badge'>Open</span>" : "<span class='badge rounded-pill bg-danger inv-badge'>Closed</span>"; ?>
                                                    </td>
                                                    <td>
                                                        <?php
                                                        $orderStatus = $order->iscompleted;
                                                        if ($orderStatus == '1') {
                                                            echo "<span class='badge rounded-pill bg-success inv-badge'>Completed</span>";
                                                        } else {
                                                            $status = 'not started';
                                                            $statusColor = '#e0ce3e';
                                                            if ($orderStatus == '2') {
                                                                $status = 'accepted';
                                                                $statusColor = '#536ccd';
                                                            } else if ($orderStatus == '3') {
                                                                $status = 'on-hold';
                                                                $statusColor = '#ed9d09';
                                                            } else if ($orderStatus == '4') {
                                                                $status = 'rejected';
                                                                $statusColor = '#e84646';
                                                            }
                                                            echo "<span class='badge rounded-pill inv-badge' style='background-color: {$statusColor};'>{$status}</span>";
                                                        }
                                                        ?>
                                                    </td>
                                                    <td>
                                                        <a href="<?= base_url(); ?>master/orderproducts/<?= $order->id; ?>/<?= $order->domainid; ?>"><i class="fa fa-eye"></i></a> &nbsp;
                                                        <?php if(trim($order->domainid) != trim($_SESSION['log_userid'])) { ?>
                                                            <?php if ($order->status == '1') { ?>
                                                                <a href="#" data-id="<?= $order->id; ?>" title="open this order" style="color: tomato;" onclick="blockStatus(event, 'token_order_master', 'id', 'status');">
                                                                    <i class="fa fa-ban" data-id="<?= $order->id; ?>" aria-hidden="true"></i>
                                                                </a>
                                                            <?php } else { ?>
                                                                <a href="#" data-id="<?= $order->id; ?>" title="close this order" onclick="unBlockStatus(event, 'token_order_master', 'id', 'status');">
                                                                    <i class="fa fa-ban" data-id="<?= $order->id; ?>" aria-hidden="true"></i>
                                                                </a>
                                                            <?php } ?> &nbsp;
                                                                <a href="#edit-completion-status" title="toggle completion status" class="completion-status-handler" data-orderid="<?= $order->id; ?>" data-bs-toggle="modal">
                                                                    <i class="fa fa-list-alt" data-orderid="<?= $order->id; ?>" aria-hidden="true"></i>
                                                                </a> &nbsp;
                                                            <?php if($order->iscompleted != '1') { ?>
                                                                <a href="#" title="mark order as complete" class="completion-btn" data-orderid="<?= $order->id; ?>" style="color:lightgreen;"><i class="fa fa-check-circle-o" aria-hidden="true"></i></a>&nbsp;
                                                            <?php } ?>
                                                        <?php } ?>
                                                         <a href="#" class="order-track-btn" title="see order track" data-log='<?= json_encode($order->log); ?>'><i class="fa fa-archive" aria-hidden="true"></i></a>
                                                    </td>
                                                </tr>
                                        <?php }
                                        } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php if (!empty($ordersArr)) { ?>
                <div class="col-md-12" style="display: flex; align-items: center; gap: 10px; margin-left: 10px;">
                    <?php echo $this->pagination->create_links(); ?>
                </div>
            <?php } ?>
        </div>
    </div>
</div>

<div class="modal fade" id="edit-completion-status" aria-hidden="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Completion Status</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" class="edit-completion-status-form">
                    <div class="row form-row">
                        <div class="col-12 col-sm-12">
                            <div class="form-group">
                                <label>Select Status</label>
                                <input type="hidden" name="orderid" class="order-id-holder" />
                                <select class="form-control" name="completion_status">
                                    <option value="0">Not Started</option>
                                    <option value="2">Accept</option>
                                    <option value="3">On Hold</option>
                                    <option value="4">Reject</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-12 col-sm-12 mb-4 d-none rejection-input-tab">
                            <label for="rejection-reason">Enter reason</label>
                            <input type="text" class="form-control" name="reason" id="rejection-reason" class="rejection-reason" />
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Edit</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="order-track-modal" aria-hidden="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Order Track</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div id="track-holder" class="modal-body">
            </div>
        </div>
    </div>
</div>

<?php
$this->load->view('master/common/footer');
?>

<script>
    $(document).ready(() => {
        $("#orders-tab").addClass('active');
    });
</script>
<script>
    const baseUrl = '<?= base_url(); ?>';
    const currentOffsetValue = '<?= $this->uri->segment(3); ?>';
    const redirectPath = 'orders';
</script>
<script src="<?= base_url('assets/master/js/common-filter-script.js'); ?>"></script>
<script src="<?= base_url('assets/master/js/common-search-script.js'); ?>"></script>
<script>
    const orderIdHolder = $(".order-id-holder");
    $(".completion-status-handler").click((e) => {
        e.preventDefault();

        orderIdHolder.val('');

        const orderId = e.target.dataset.orderid;
        orderIdHolder.val(orderId.trim());
    });
    
    $("[name='completion_status']").on('change', function() {
        const status = $(this).val().trim();
        const rejectionInputTab = $(".rejection-input-tab");
        
        if(status === '4') {
            rejectionInputTab.removeClass('d-none');
            return;
        }

        if(!rejectionInputTab.hasClass('d-none')) rejectionInputTab.addClass('d-none');
    });

    $(".edit-completion-status-form").submit((e) => {
        e.preventDefault();

        if(confirm('Are you sure? Wan\'t to change the order status??')) {
            const formData = new FormData(e.target);
            $.ajax({
                method: 'POST',
                contentType: false,
                url: '<?= base_url(); ?>master/edit_completion_status',
                processData: false,
                data: formData,
                success: (res) => {
                    if(res === 'success') {
                        $("#edit-completion-status").modal('hide');
                        showAlert('success', 'Successfully changed the status..');
                        setTimeout(() => location.reload(), 1500);
                        return;
                    }

                    showAlert('danger', res);
                }
            });
        }
    });
    
    function getStatus(orderStatus) {
        let status = 'not-completed';
        
        switch(orderStatus) {
                    case '1': 
                        status = 'completed';
                        break;
                        
                    case '2': 
                        status = 'accepted';
                        break;
                        
                    case '3': 
                        status = 'on-hold';
                        break;
                        
                    case '4': 
                        status = 'rejected';
                        break;
                    
                }
        
        return status;
    }
    
    const months = [ 'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec' ];
    
    function getPreferredDateTime(createDateTime) {
        const splitDate = createDateTime.split(' ');
        const trackDate = splitDate[0].split('-');
    
        return `${trackDate[2]} ${months[parseInt(trackDate[1]) - 1]}, ${trackDate[0]} | ${splitDate[1]}`;
        // const preferredDate = '';
    }
    
    $(".order-track-btn").on('click', function(e) {
        e.preventDefault();
        
        const orderTrack = JSON.parse($(this).attr('data-log').trim());
        
        let trackHtml = '<div class="py-5 text-center">No track found!<div>';
        const trackHolder = $("#track-holder");
        
        if(orderTrack.length > 0) {
            trackHtml = '<ul class="d-flex flex-column gap-3">';
            
            orderTrack.forEach((track) => {
                const status = getStatus(track.status.trim());
                const domainName = ('<?= $_SESSION['log_domainname']; ?>' == track.domainname) ? 'You' : track.domainname;
                const trackDateTime = getPreferredDateTime(track.createdatetime.trim());
                
                trackHtml += `<li>
                    <span><strong>${domainName}</strong> updated status to <strong>'${status}'</strong></span>
                    <br />
                    <span class="track-date">${trackDateTime}</span>
                </li>`; 
            });
            
            trackHtml += '</ul>'
        }
        
        trackHolder.html(trackHtml);
        
        $("#order-track-modal").modal('show');
    });

    $("#main-searching-form").on('submit', function(e) {
        handleMainSearch(e, $(this), 'orders');
    });
</script>

<?php if($order->iscompleted != '1') { ?>
<script>
    $(".completion-btn").click(function(e) {
        e.preventDefault();

        if(confirm('Are you sure? You wan\'t to mark this order as complete??')) {
            const orderId = $(this).attr('data-orderid');
            const formData = new FormData();
            formData.append('orderId', orderId);
            $.ajax({
                method: 'POST',
                processData: false,
                url: '<?= base_url(); ?>master/complete_order/',
                data: formData,
                contentType: false,
                success: (res) => {
                    if(res === 'success') {
                        showAlert('success', 'Successfully changed the status to completed..');
                        setTimeout(() => location.reload(), 1500);
                        return;
                    }

                    showAlert('danger', res);
                }
            });
        }
    });
</script>
<?php } ?>