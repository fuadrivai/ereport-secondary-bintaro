<div class="card">
    <div class="header">
        <h4 class="title">CORE Submissions</h4>
        <p class="category">Manage student submissions for CORE Program</p>
    </div>
    <div class="content">
        <?php if($this->session->flashdata('msg')): ?>
            <div class="alert alert-success">
                <span><b> Success - </b> <?php echo $this->session->flashdata('msg'); ?></span>
            </div>
        <?php endif; ?>
        
        <div style="margin-bottom: 20px;">
            <a href="<?php echo base_url('core_submission/manual_add'); ?>" class="btn btn-primary btn-fill"><i class="fa fa-plus"></i> Manual Add (Auto-Approve)</a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-striped" id="datatabel">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Date</th>
                        <th>Student Name</th>
                        <th>Pillar</th>
                        <th>Target Requirement</th>
                        <th>Evidence Title</th>
                        <th>Evidence Link</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; foreach($submissions as $s): ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo date('d M Y H:i', strtotime($s['submitted_at'])); ?></td>
                        <td><?php echo $s['nama_siswa']; ?></td>
                        <td><?php echo $s['pillar']; ?></td>
                        <td><?php echo $s['requirement']; ?></td>
                        <td><?php echo !empty($s['title']) ? $s['title'] : '-'; ?></td>
                        <td>
                            <?php if($s['file_link']): ?>
                                <a href="<?php echo $s['file_link']; ?>" target="_blank" class="btn btn-xs btn-default"><i class="fa fa-link"></i> View File</a>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php 
                            if($s['status'] == 'pending') {
                                echo '<span class="label label-warning">Pending</span>';
                            } else if($s['status'] == 'approved') {
                                echo '<span class="label label-success">Approved</span>';
                            } else {
                                echo '<span class="label label-danger">Rejected</span>';
                            }
                            ?>
                        </td>
                        <td>
                            <?php if($s['status'] == 'pending'): ?>
                                <a href="<?php echo base_url('core_submission/change_status/'.$s['id'].'/approved'); ?>" class="btn btn-xs btn-success" onclick="return confirm('Approve this submission?');"><i class="fa fa-check"></i></a>
                                <a href="<?php echo base_url('core_submission/change_status/'.$s['id'].'/rejected'); ?>" class="btn btn-xs btn-danger" onclick="return confirm('Reject this submission?');"><i class="fa fa-times"></i></a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script type="text/javascript">
    $(document).ready(function() {
        $('#datatabel').DataTable({
            "order": [[ 1, "desc" ]]
        });
    });
</script>
