<div class="card">
    <div class="header">
        <h4 class="title">Manual Add Submission (Auto-Approve)</h4>
    </div>
    <div class="content">
        <form action="<?php echo base_url('core_submission/save_manual'); ?>" method="post">
            
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Student</label>
                        <select name="id_siswa" class="form-control" required>
                            <option value="">-- Select Student --</option>
                            <?php foreach($students as $s): ?>
                                <option value="<?php echo $s['id']; ?>"><?php echo $s['nama']; ?> (NIS: <?php echo $s['nis']; ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Pillar</label>
                        <select id="pillar" class="form-control" required onchange="loadTargets()">
                            <option value="">-- Select Pillar --</option>
                            <?php foreach($pillars as $p): ?>
                                <option value="<?php echo $p; ?>"><?php echo $p; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label>Target</label>
                        <select name="target_id" id="target_id" class="form-control" required>
                            <option value="">-- Select Target --</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label>Evidence Title (Optional for Manual Add)</label>
                        <input type="text" name="title" class="form-control" placeholder="e.g. Manual entry note">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label>Evidence Link (Optional for Manual Add)</label>
                        <input type="text" name="file_link" class="form-control" placeholder="https://...">
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-success btn-fill pull-right">Submit & Auto-Approve</button>
            <a href="<?php echo base_url('core_submission'); ?>" class="btn btn-default btn-fill pull-right" style="margin-right: 10px;">Cancel</a>
            <div class="clearfix"></div>
        </form>
    </div>
</div>

<script>
function loadTargets() {
    var pillar = $('#pillar').val();
    if (pillar == '') {
        $('#target_id').html('<option value="">-- Select Target --</option>');
        return;
    }
    
    $.ajax({
        url: '<?php echo base_url("core_submission/get_targets"); ?>',
        type: 'POST',
        data: {pillar: pillar},
        dataType: 'json',
        success: function(data) {
            var html = '<option value="">-- Select Target --</option>';
            for(var i=0; i<data.length; i++) {
                var level = data[i].target_level == 'M' ? 'Mandatory' : 'Encouraged';
                html += '<option value="'+data[i].id+'">'+data[i].requirement+' ('+level+')</option>';
            }
            $('#target_id').html(html);
        }
    });
}
</script>
