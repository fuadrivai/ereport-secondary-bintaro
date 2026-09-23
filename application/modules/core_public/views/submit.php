<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
    <title>Submit CORE Program</title>
    <meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0' name='viewport' />
    
    <!-- Bootstrap core CSS -->
    <link href="<?php echo base_url(); ?>aset/css/bootstrap.min.css" rel="stylesheet" />
    <link href="<?php echo base_url(); ?>aset/css/pe-icon-7-stroke.css" rel="stylesheet" />
    <link href="<?php echo base_url(); ?>aset/plugins/fa/css/font-awesome.min.css" rel="stylesheet">
    
    <script src="<?php echo base_url(); ?>aset/js/jquery-1.10.2.js" type="text/javascript"></script>
    <script src="<?php echo base_url(); ?>aset/js/bootstrap.min.js" type="text/javascript"></script>

    <style>
        body {
            background-color: #f8fafc;
            font-family: 'Inter', sans-serif;
            padding-top: 50px;
        }
        .card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            padding: 30px;
            margin-bottom: 30px;
        }
        .header-title {
            text-align: center;
            margin-bottom: 30px;
            color: #1e293b;
        }
        .btn-submit {
            background-color: #4f46e5;
            color: white;
            border-radius: 8px;
            padding: 10px 20px;
            font-weight: 600;
            border: none;
            width: 100%;
        }
        .btn-submit:hover {
            background-color: #4338ca;
            color: white;
        }
        .form-group label {
            font-weight: 600;
            color: #475569;
        }
        .form-control {
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            padding: 10px;
            height: auto;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row">
        <div class="col-md-8 col-md-offset-2">
            <div class="card">
                <h3 class="header-title"><i class="pe-7s-star" style="color:#f59e0b;"></i> CORE Program Submission</h3>
                
                <?php if($this->session->flashdata('msg')): ?>
                    <div class="alert alert-success" style="border-radius: 8px;">
                        <i class="fa fa-check-circle"></i> <?php echo $this->session->flashdata('msg'); ?>
                    </div>
                <?php endif; ?>
                
                <?php if($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger" style="border-radius: 8px;">
                        <i class="fa fa-exclamation-circle"></i> <?php echo $this->session->flashdata('error'); ?>
                    </div>
                <?php endif; ?>

                <form action="<?php echo base_url('core_public/submit_target'); ?>" method="post">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Class</label>
                                <select name="id_kelas" id="id_kelas" class="form-control" required onchange="loadStudentsAndTargets()">
                                    <option value="">-- Select Class --</option>
                                    <?php foreach($classes as $c): ?>
                                        <option value="<?php echo $c['id']; ?>"><?php echo $c['nama']; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Your Name</label>
                                <select name="id_siswa" id="id_siswa" class="form-control" required>
                                    <option value="">-- Select Student --</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Pillar</label>
                                <select name="pillar" id="pillar" class="form-control" required onchange="loadTargets()">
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
                                <label>Evidence Title</label>
                                <input type="text" name="title" class="form-control" placeholder="e.g. Documentation of community service" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Evidence File Link (Google Drive, OneDrive, etc.)</label>
                                <input type="url" name="file_link" class="form-control" placeholder="https://..." required>
                                <small class="text-muted">Make sure the link is accessible by your homeroom teacher.</small>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-submit"><i class="fa fa-paper-plane"></i> Submit Evidence</button>
                    
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function loadStudentsAndTargets() {
    loadStudents();
    loadTargets();
}

function loadStudents() {
    var id_kelas = $('#id_kelas').val();
    if (id_kelas == '') {
        $('#id_siswa').html('<option value="">-- Select Student --</option>');
        return;
    }
    
    $.ajax({
        url: '<?php echo base_url("core_public/get_students"); ?>',
        type: 'POST',
        data: {id_kelas: id_kelas},
        dataType: 'json',
        success: function(data) {
            var html = '<option value="">-- Select Student --</option>';
            for(var i=0; i<data.length; i++) {
                html += '<option value="'+data[i].id+'">'+data[i].nama+'</option>';
            }
            $('#id_siswa').html(html);
        }
    });
}

function loadTargets() {
    var pillar = $('#pillar').val();
    var id_kelas = $('#id_kelas').val();
    
    if (pillar == '' || id_kelas == '') {
        $('#target_id').html('<option value="">-- Select Target --</option>');
        return;
    }
    
    $.ajax({
        url: '<?php echo base_url("core_public/get_targets"); ?>',
        type: 'POST',
        data: {pillar: pillar, id_kelas: id_kelas},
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

</body>
</html>
