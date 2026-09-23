<div class="card">
    <div class="header">
        <h4 class="title">CORE Targets</h4>
        <p class="category">Manage targets for the CORE Program</p>
    </div>
    <div class="content">
        <?php if($this->session->flashdata('msg')): ?>
            <div class="alert alert-success">
                <span><b> Success - </b> <?php echo $this->session->flashdata('msg'); ?></span>
            </div>
        <?php endif; ?>
        
        <div style="margin-bottom: 20px;">
            <a href="<?php echo base_url('core_target/add'); ?>" class="btn btn-primary btn-fill"><i class="fa fa-plus"></i> Add New Target</a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-striped" id="datatabel">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Class Level</th>
                        <th>Pillar</th>
                        <th>Component</th>
                        <th>Requirement</th>
                        <th>Qty</th>
                        <th>Level</th>
                        <th>Evidence</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; foreach($targets as $t): ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td>Grade <?php echo $t['tingkat']; ?></td>
                        <td><?php echo $t['pillar']; ?></td>
                        <td><?php echo $t['component']; ?></td>
                        <td><?php echo $t['requirement']; ?></td>
                        <td><?php echo $t['target_qty']; ?></td>
                        <td><?php echo $t['target_level'] == 'M' ? '<span class="label label-danger">Mandatory</span>' : '<span class="label label-info">Encouraged</span>'; ?></td>
                        <td><?php echo $t['evidence']; ?></td>
                        <td>
                            <a href="<?php echo base_url('core_target/edit/'.$t['id']); ?>" class="btn btn-xs btn-info"><i class="fa fa-edit"></i></a>
                            <a href="<?php echo base_url('core_target/delete/'.$t['id']); ?>" class="btn btn-xs btn-danger" onclick="return confirm('Are you sure you want to delete this?');"><i class="fa fa-trash"></i></a>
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
        $('#datatabel').DataTable();
    });
</script>
