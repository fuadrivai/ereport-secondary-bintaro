<div class="card">
    <div class="header">
        <h4 class="title"><?php echo $mode == 'add' ? 'Add' : 'Edit'; ?> CORE Target</h4>
    </div>
    <div class="content">
        <form action="<?php echo base_url('core_target/save'); ?>" method="post">
            <input type="hidden" name="mode" value="<?php echo $mode; ?>">
            <input type="hidden" name="id" value="<?php echo $mode == 'edit' ? $data['id'] : ''; ?>">
            
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Pillar</label>
                        <select name="pillar" class="form-control" required>
                            <option value="">-- Select Pillar --</option>
                            <?php foreach($pillars as $p): ?>
                                <option value="<?php echo $p; ?>" <?php echo ($mode == 'edit' && $data['pillar'] == $p) ? 'selected' : ''; ?>><?php echo $p; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Class Level (Tingkat)</label>
                        <select name="tingkat" class="form-control" required>
                            <option value="">-- Select Level --</option>
                            <option value="7" <?php echo ($mode == 'edit' && $data['tingkat'] == '7') ? 'selected' : ''; ?>>Grade 7</option>
                            <option value="8" <?php echo ($mode == 'edit' && $data['tingkat'] == '8') ? 'selected' : ''; ?>>Grade 8</option>
                            <option value="9" <?php echo ($mode == 'edit' && $data['tingkat'] == '9') ? 'selected' : ''; ?>>Grade 9</option>
                            <option value="10" <?php echo ($mode == 'edit' && $data['tingkat'] == '10') ? 'selected' : ''; ?>>Grade 10</option>
                            <option value="11" <?php echo ($mode == 'edit' && $data['tingkat'] == '11') ? 'selected' : ''; ?>>Grade 11</option>
                            <option value="12" <?php echo ($mode == 'edit' && $data['tingkat'] == '12') ? 'selected' : ''; ?>>Grade 12</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label>Component (Description)</label>
                        <textarea name="component" class="form-control" rows="2" required><?php echo $mode == 'edit' ? $data['component'] : ''; ?></textarea>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label>Requirement (Description)</label>
                        <textarea name="requirement" class="form-control" rows="3" required><?php echo $mode == 'edit' ? $data['requirement'] : ''; ?></textarea>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Target Quantity</label>
                        <input type="number" name="target_qty" class="form-control" value="<?php echo $mode == 'edit' ? $data['target_qty'] : '1'; ?>" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Level (M/E)</label>
                        <select name="target_level" class="form-control" required>
                            <option value="M" <?php echo ($mode == 'edit' && $data['target_level'] == 'M') ? 'selected' : ''; ?>>M = Mandatory (scored)</option>
                            <option value="E" <?php echo ($mode == 'edit' && $data['target_level'] == 'E') ? 'selected' : ''; ?>>E = Encouraged (tracked, not scored)</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label>Suggested Time (Description)</label>
                        <input type="text" name="suggested_time" class="form-control" value="<?php echo $mode == 'edit' ? $data['suggested_time'] : ''; ?>">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label>Evidence (Description)</label>
                        <textarea name="evidence" class="form-control" rows="2" required><?php echo $mode == 'edit' ? $data['evidence'] : ''; ?></textarea>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-info btn-fill pull-right">Save Target</button>
            <a href="<?php echo base_url('core_target'); ?>" class="btn btn-default btn-fill pull-right" style="margin-right: 10px;">Cancel</a>
            <div class="clearfix"></div>
        </form>
    </div>
</div>
