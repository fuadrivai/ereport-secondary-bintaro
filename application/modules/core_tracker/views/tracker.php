<style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap');
    
    .tracker-card {
        background: #ffffff;
        border-radius: 16px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        border: 1px solid #f1f5f9;
        overflow: hidden;
        font-family: 'Outfit', sans-serif;
    }
    .tracker-header {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        padding: 24px 30px;
        color: white;
        position: relative;
    }
    .tracker-header h4 {
        margin: 0;
        font-size: 24px;
        font-weight: 700;
        letter-spacing: -0.5px;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .tracker-header h4 i {
        color: #38bdf8;
    }
    .tracker-header p {
        margin: 8px 0 0 0;
        color: #94a3b8;
        font-size: 14px;
        font-weight: 300;
    }
    .tracker-body {
        padding: 30px;
        background: #f8fafc;
    }
    .control-panel {
        background: white;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02);
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border: 1px solid #e2e8f0;
    }
    .class-selector label {
        font-weight: 600;
        color: #475569;
        margin-right: 12px;
        text-transform: uppercase;
        font-size: 12px;
        letter-spacing: 1px;
    }
    .class-selector select {
        border-radius: 8px;
        border: 2px solid #e2e8f0;
        padding: 8px 16px;
        font-family: 'Outfit', sans-serif;
        font-weight: 500;
        color: #1e293b;
        outline: none;
        transition: all 0.2s ease;
    }
    .class-selector select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }
    .stats-badge {
        background: #f1f5f9;
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
        color: #475569;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .table-container {
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 10px 20px -5px rgba(0,0,0,0.05);
        background: white;
        border: 1px solid #e2e8f0;
        position: relative;
    }
    .tracker-scroll {
        overflow-x: auto;
        overflow-y: hidden;
    }
    .table-tracker {
        width: max-content;
        border-collapse: separate;
        border-spacing: 0;
        margin: 0;
        font-size: 14px;
    }
    .table-tracker th, .table-tracker td {
        padding: 14px 20px;
        white-space: nowrap;
        border-bottom: 1px solid #e2e8f0;
        border-right: 1px solid #f1f5f9;
    }
    .table-tracker thead th {
        font-weight: 600;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .table-tracker tbody tr {
        transition: background-color 0.2s ease;
    }
    .table-tracker tbody tr:hover {
        background-color: #f8fafc;
    }
    .table-tracker tbody tr:last-child td {
        border-bottom: none;
    }
    
    /* Sticky Columns Magic */
    .sticky-col-1, .sticky-col-2 {
        position: sticky;
        background: white;
        z-index: 10;
    }
    .sticky-col-1 { left: 0; min-width: 60px; text-align: center; }
    .sticky-col-2 { 
        left: 60px; 
        min-width: 250px;
        border-right: 2px solid #e2e8f0 !important;
        box-shadow: 5px 0 15px rgba(0,0,0,0.03);
    }
    
    .table-tracker thead .sticky-col-1, 
    .table-tracker thead .sticky-col-2 {
        background: #f8fafc;
        z-index: 20;
    }
    .table-tracker tbody tr:hover .sticky-col-1,
    .table-tracker tbody tr:hover .sticky-col-2 {
        background-color: #f8fafc;
    }
    
    /* Pillar Colors */
    .pillar-C { background: linear-gradient(to bottom, #eff6ff, #ffffff); border-top: 4px solid #3b82f6 !important; color: #1e3a8a !important; }
    .pillar-O { background: linear-gradient(to bottom, #f0fdf4, #ffffff); border-top: 4px solid #22c55e !important; color: #14532d !important; }
    .pillar-R { background: linear-gradient(to bottom, #fffbeb, #ffffff); border-top: 4px solid #f59e0b !important; color: #78350f !important; }
    .pillar-E { background: linear-gradient(to bottom, #fdf2f8, #ffffff); border-top: 4px solid #ec4899 !important; color: #831843 !important; }
    
    .target-header {
        text-align: center;
    }
    .target-title {
        font-weight: 700;
        font-size: 14px;
        margin-bottom: 4px;
    }
    .target-meta {
        font-size: 11px;
        opacity: 0.7;
        font-weight: 500;
    }
    .sub-header th {
        background: #f8fafc;
        font-size: 12px;
        color: #64748b;
        text-align: center;
        border-top: 1px solid #e2e8f0;
    }
    
    /* Status Badges */
    .status-badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .status-completed { background: #dcfce7; color: #166534; }
    .status-progress { background: #fef3c7; color: #92400e; }
    .status-rejected { background: #fee2e2; color: #991b1b; }
    .status-empty { color: #cbd5e1; font-style: italic; font-size: 12px; }
    
    .evidence-btn {
        background: white;
        border: 1px solid #e2e8f0;
        padding: 6px 12px;
        border-radius: 8px;
        color: #475569;
        font-size: 12px;
        font-weight: 500;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.2s ease;
    }
    .evidence-btn:hover {
        border-color: #cbd5e1;
        background: #f8fafc;
        color: #0f172a;
        transform: translateY(-1px);
        box-shadow: 0 2px 4px rgba(0,0,0,0.02);
    }
    .manual-tag {
        background: #f1f5f9;
        color: #64748b;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.5px;
    }
</style>

<div class="tracker-card">
    <div class="tracker-header">
        <h4><i class="pe-7s-graph2"></i> CORE Program Tracker</h4>
        <p>Real-time monitoring matrix for student submissions</p>
    </div>
    
    <div class="tracker-body">
        
        <div class="control-panel">
            <form action="<?php echo base_url('core_tracker'); ?>" method="get" class="class-selector">
                <label>Active Class</label>
                <select name="class_id" onchange="this.form.submit()">
                    <?php foreach($classes as $c): ?>
                        <option value="<?php echo $c['id']; ?>" <?php echo $c['id'] == $selected_class_id ? 'selected' : ''; ?>><?php echo $c['nama']; ?></option>
                    <?php endforeach; ?>
                </select>
            </form>
            
            <?php if($selected_class_id && $selected_kelas): ?>
            <div class="stats-badge">
                <i class="fa fa-users text-primary"></i> Grade <?php echo $selected_kelas->tingkat; ?> &bull; <?php echo count($students); ?> Students Enrolled
            </div>
            <?php endif; ?>
        </div>

        <?php if($selected_class_id && $selected_kelas): ?>
            
            <div class="table-container">
                <div class="tracker-scroll">
                    <table class="table-tracker">
                        <thead>
                            <tr>
                                <th rowspan="2" class="sticky-col-1">#</th>
                                <th rowspan="2" class="sticky-col-2">Student Name</th>
                                
                                <?php 
                                function getPillarClass($pillar) {
                                    if (strpos($pillar, 'Character') !== false) return 'pillar-C';
                                    if (strpos($pillar, 'Outreach') !== false) return 'pillar-O';
                                    if (strpos($pillar, 'Resilience') !== false) return 'pillar-R';
                                    if (strpos($pillar, 'Exploration') !== false) return 'pillar-E';
                                    return '';
                                }
                                function getPillarPrefix($pillar) {
                                    if (strpos($pillar, 'Character') !== false) return '[C]';
                                    if (strpos($pillar, 'Outreach') !== false) return '[O]';
                                    if (strpos($pillar, 'Resilience') !== false) return '[R]';
                                    if (strpos($pillar, 'Exploration') !== false) return '[E]';
                                    return '';
                                }

                                if (empty($targets)) {
                                    echo '<th style="text-align:left; padding: 30px; font-weight:normal; color:#64748b;">No CORE targets assigned for Grade '.$selected_kelas->tingkat.'.</th>';
                                }

                                foreach($targets as $t): 
                                    $pClass = getPillarClass($t['pillar']);
                                    $prefix = getPillarPrefix($t['pillar']);
                                ?>
                                    <th colspan="2" class="target-header <?php echo $pClass; ?>">
                                        <div class="target-title"><?php echo $prefix . ' ' . $t['requirement']; ?></div>
                                        <div class="target-meta">Target: <?php echo $t['target_qty']; ?> &bull; <?php echo $t['target_level'] == 'M' ? 'Mandatory' : 'Encouraged'; ?></div>
                                    </th>
                                <?php endforeach; ?>
                            </tr>
                            <tr class="sub-header">
                                <?php foreach($targets as $t): ?>
                                    <th>Status</th>
                                    <th>Evidence / Notes</th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($students)): ?>
                                <tr>
                                    <td colspan="<?php echo 2 + (count($targets)*2); ?>" class="text-center" style="padding: 40px; color: #64748b;">
                                        <i class="fa fa-folder-open-o" style="font-size: 24px; margin-bottom: 10px; display: block;"></i>
                                        No students found in this class.
                                    </td>
                                </tr>
                            <?php endif; ?>
                            
                            <?php $no=1; foreach($students as $s): ?>
                                <tr>
                                    <td class="sticky-col-1 text-center" style="color: #94a3b8; font-weight: 500;"><?php echo $no++; ?></td>
                                    <td class="sticky-col-2">
                                        <div style="font-weight: 600; color: #1e293b;"><?php echo $s['nama']; ?></div>
                                        <div style="font-size: 12px; color: #94a3b8;">NIS: <?php echo $s['nis']; ?></div>
                                    </td>
                                    
                                    <?php foreach($targets as $t): 
                                        $matrix_data = isset($matrix[$s['id']][$t['id']]) ? $matrix[$s['id']][$t['id']] : null;
                                        $target_qty = $t['target_qty'];
                                        
                                        $statusHtml = '<span class="status-empty">-</span>';
                                        $evidenceHtml = '';
                                        
                                        if ($matrix_data) {
                                            $approved = $matrix_data['approved_count'];
                                            $pending = $matrix_data['pending_count'];
                                            
                                            if ($approved >= $target_qty) {
                                                $statusHtml = '<span class="status-badge status-completed"><i class="fa fa-check-circle"></i> Completed</span>';
                                            } else if ($approved + $pending > 0) {
                                                $statusHtml = '<span class="status-badge status-progress"><i class="fa fa-clock-o"></i> In Progress ('.$approved.'/'.$target_qty.')</span>';
                                            } else {
                                                $statusHtml = '<span class="status-badge status-rejected"><i class="fa fa-times-circle"></i> Rejected</span>';
                                            }
                                            
                                            $links = [];
                                            $count = 1;
                                            foreach($matrix_data['submissions'] as $sub) {
                                                if ($sub['file_link']) {
                                                    $titleText = !empty($sub['title']) ? $sub['title'] : 'File '.$count;
                                                    $links[] = '<a href="'.$sub['file_link'].'" target="_blank" class="evidence-btn"><i class="fa fa-external-link"></i> '.$titleText.'</a>';
                                                } else {
                                                    $titleText = !empty($sub['title']) ? $sub['title'] : 'MANUAL #'.$count;
                                                    $links[] = '<span class="manual-tag">'.$titleText.'</span>';
                                                }
                                                $count++;
                                            }
                                            $evidenceHtml = '<div style="display:flex; flex-direction:column; gap:6px; align-items:center;">' . implode('', $links) . '</div>';
                                        }
                                    ?>
                                        <td class="text-center"><?php echo $statusHtml; ?></td>
                                        <td class="text-center"><?php echo $evidenceHtml; ?></td>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
        <?php else: ?>
            <div style="text-align: center; padding: 60px 20px;">
                <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="80" style="opacity: 0.5; margin-bottom: 20px;">
                <h4 style="color: #475569; font-weight: 600; margin: 0 0 10px 0;">No Class Selected</h4>
                <p style="color: #94a3b8;">Please select a class from the dropdown above to view the tracking matrix.</p>
            </div>
        <?php endif; ?>

    </div>
</div>
