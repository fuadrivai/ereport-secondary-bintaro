<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My CORE Progress</title>
    <!-- Include FontAwesome and Bootstrap if available, otherwise just use standard styles -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Sora:wght@500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            /* Brand palette sampled from the Mutiara Harapan Islamic School Bintaro logo */
            --maroon: #c2284f;
            --maroon-light: #d6336c;
            --maroon-deep: #7a1030;
            --maroon-black: #3d0818;
            --leaf-light: #c5dc7f;
            --leaf: #9abc3c;
            --leaf-dark: #6f8a2e;
            --gold: #f59e0b;

            /* Pillar accents, drawn from the brand palette above */
            --c-color: var(--maroon);
            --o-color: var(--leaf);
            --r-color: var(--leaf-dark);
            --e-color: var(--gold);
            --ink: #0f172a;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: #f8fafc;
            margin: 0;
            padding: 20px;
            color: #334155;
        }

        h2, .target-title, .stat-value, .level-tag, .chip-label, .compass-percent {
            font-family: 'Sora', sans-serif;
        }

        .tracker-card {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
            overflow: hidden;
            max-width: 1000px;
            margin: 0 auto;
        }

        .tracker-header {
            background: linear-gradient(135deg, var(--maroon-light) 0%, var(--maroon-deep) 100%);
            padding: 30px;
            color: white;
            position: relative;
        }

        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 24px;
            flex-wrap: wrap;
        }

        .tracker-header h2 {
            margin: 0;
            font-size: 28px;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .tracker-header p {
            margin: 10px 0 0 0;
            color: #94a3b8;
            font-size: 15px;
            font-weight: 300;
        }

        .profile-badge {
            background: rgba(255,255,255,0.1);
            padding: 8px 16px;
            border-radius: 20px;
            display: inline-block;
            margin-top: 15px;
            font-size: 14px;
            font-weight: 500;
        }

        .level-tag {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 14px;
            font-size: 14px;
            font-weight: 600;
            color: #fde68a;
        }

        .level-icon {
            font-size: 18px;
        }

        /* Compass badge */
        .compass-wrap {
            flex-shrink: 0;
            text-align: center;
        }

        .compass-svg {
            width: 170px;
            height: 170px;
        }

        .compass-arc {
            transition: stroke-dasharray 0.6s ease;
        }

        .compass-percent {
            fill: #ffffff;
            font-size: 30px;
            font-weight: 700;
        }

        .compass-caption {
            fill: #94a3b8;
            font-size: 11px;
            font-weight: 500;
        }

        .compass-label {
            fill: #cbd5e1;
            font-size: 13px;
            font-weight: 700;
        }

        .focus-hint {
            margin-top: 10px;
            font-size: 12.5px;
            color: #cbd5e1;
            max-width: 180px;
        }

        .tracker-body {
            padding: 30px;
        }

        .error-state {
            text-align: center;
            padding: 40px 20px;
        }

        .error-state h3 {
            color: #ef4444;
            margin-bottom: 10px;
        }

        /* Pillar strip / filter chips */
        .pillar-strip {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 12px;
            margin-bottom: 28px;
        }

        .pillar-chip {
            --pillar-color: #64748b;
            background: white;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 10px;
            cursor: pointer;
            text-align: left;
            font-family: 'Outfit', sans-serif;
            display: flex;
            flex-direction: column;
            gap: 4px;
            transition: all 0.2s ease;
        }

        .pillar-chip:hover {
            border-color: var(--pillar-color);
            transform: translateY(-2px);
        }

        .pillar-chip.active {
            border-color: var(--pillar-color);
            box-shadow: 0 0 0 2px color-mix(in srgb, var(--pillar-color) 25%, transparent);
        }

        .chip-icon {
            font-size: 18px;
        }

        .chip-label {
            font-size: 12px;
            font-weight: 600;
            color: #1e293b;
            line-height: 1.25;
        }

        .chip-count {
            font-size: 11px;
            color: #64748b;
            font-weight: 500;
        }

        .chip-bar {
            display: block;
            height: 5px;
            border-radius: 3px;
            background: #f1f5f9;
            overflow: hidden;
            margin-top: 2px;
        }

        .chip-bar-fill {
            display: block;
            height: 100%;
            background: var(--pillar-color);
            border-radius: 3px;
            transition: width 0.5s ease;
        }

        .target-list {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .target-item {
            background: white;
            border-radius: 12px;
            padding: 20px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02);
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            transition: all 0.2s ease;
        }

        .target-item:hover {
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05);
            transform: translateY(-2px);
        }

        /* Pillar Colors */
        .pillar-C { border-left: 4px solid var(--c-color); }
        .pillar-O { border-left: 4px solid var(--o-color); }
        .pillar-R { border-left: 4px solid var(--r-color); }
        .pillar-E { border-left: 4px solid var(--e-color); }

        .target-info {
            flex: 1;
        }

        .target-title {
            font-size: 16px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .target-icon {
            font-size: 15px;
        }

        .target-meta {
            font-size: 13px;
            color: #64748b;
            font-weight: 500;
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .mini-progress {
            height: 6px;
            background: #f1f5f9;
            border-radius: 3px;
            overflow: hidden;
            margin-top: 12px;
            max-width: 260px;
        }

        .mini-progress-fill {
            display: block;
            height: 100%;
            background: var(--maroon);
            border-radius: 3px;
            transition: width 0.5s ease;
        }

        .pillar-C .mini-progress-fill { background: var(--c-color); }
        .pillar-O .mini-progress-fill { background: var(--o-color); }
        .pillar-R .mini-progress-fill { background: var(--r-color); }
        .pillar-E .mini-progress-fill { background: var(--e-color); }

        .target-status {
            text-align: right;
            min-width: 150px;
            margin-left: 20px;
        }

        .status-badge {
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 10px;
        }

        .status-completed { background: #eef6dc; color: #4a6023; animation: glow-complete 2.5s ease-in-out infinite; }
        .status-progress { background: #fef3c7; color: #92400e; }
        .status-rejected { background: #fbe4ea; color: #7a1030; }
        .status-empty { background: #f1f5f9; color: #475569; }

        @keyframes glow-complete {
            0%, 100% { box-shadow: 0 0 0 0 rgba(154, 188, 60, 0.3); }
            50% { box-shadow: 0 0 0 5px rgba(154, 188, 60, 0); }
        }

        .submissions-list {
            display: flex;
            flex-direction: column;
            gap: 6px;
            align-items: flex-end;
        }

        .evidence-link {
            background: #fdf2f6;
            border: 1px solid #f3d3de;
            padding: 4px 10px;
            border-radius: 6px;
            color: var(--maroon);
            font-size: 11px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .evidence-link:hover {
            background: #fbe4ea;
            border-color: #eeb4c6;
        }

        .manual-tag {
            background: #f1f5f9;
            color: #64748b;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
        }

        /* Submit Form Styles */
        .btn-submit {
            background: #fdf2f6;
            color: var(--maroon);
            border: 1px solid #f3d3de;
            padding: 6px 14px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-submit:hover {
            background: #fbe4ea;
            border-color: var(--maroon-light);
        }

        .submit-container {
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px dashed #e2e8f0;
        }

        .submit-form {
            display: flex;
            gap: 10px;
            margin-top: 10px;
            flex-wrap: wrap;
        }

        .input-link {
            flex: 1;
            min-width: 200px;
            padding: 8px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 13px;
            outline: none;
            font-family: 'Outfit', sans-serif;
            transition: all 0.2s;
        }

        .input-link:focus {
            border-color: var(--maroon);
            box-shadow: 0 0 0 2px rgba(194, 40, 79, 0.2);
        }

        .btn-send {
            background: var(--maroon);
            color: white;
            border: none;
            padding: 8px 18px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-send:hover {
            background: var(--maroon-deep);
        }

        .btn-send:disabled {
            background: #94a3b8;
            cursor: not-allowed;
        }

        .submission-message {
            font-size: 12.5px;
            margin-top: 8px;
            font-weight: 500;
            width: 100%;
        }

        .msg-success { color: #16a34a; }
        .msg-error { color: #dc2626; }

        /* Confetti */
        .confetti-piece {
            position: fixed;
            top: -10px;
            width: 8px;
            height: 8px;
            border-radius: 2px;
            z-index: 9999;
            opacity: 0.9;
            pointer-events: none;
            animation-name: confetti-fall;
            animation-timing-function: ease-in;
        }

        @keyframes confetti-fall {
            0% { transform: translateY(0) rotate(0deg); opacity: 1; }
            100% { transform: translateY(100vh) rotate(540deg); opacity: 0; }
        }

        @media (prefers-reduced-motion: reduce) {
            .status-completed { animation: none; }
            .confetti-piece { display: none; }
        }

        @media (max-width: 600px) {
            .header-top {
                flex-direction: column;
                align-items: flex-start;
            }
            .compass-wrap {
                align-self: center;
            }
            .pillar-strip {
                grid-template-columns: repeat(2, 1fr);
            }
            .target-item {
                flex-direction: column;
            }
            .target-status {
                margin-left: 0;
                margin-top: 15px;
                text-align: left;
                width: 100%;
            }
            .submissions-list {
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>

    <?php
    // Pillar definitions used throughout the page
    $pillarDefs = array(
        'C' => array('label' => 'Character & Community', 'icon' => '🤝', 'color' => '#c2284f'),
        'O' => array('label' => 'Outreach & Wellbeing', 'icon' => '💚', 'color' => '#9abc3c'),
        'R' => array('label' => 'Resilience & Readiness', 'icon' => '🛡️', 'color' => '#6f8a2e'),
        'E' => array('label' => 'Exploration & Experiment', 'icon' => '🚀', 'color' => '#f59e0b'),
    );

    function getPillarKey($pillar) {
        if (strpos($pillar, 'Character') !== false) return 'C';
        if (strpos($pillar, 'Outreach') !== false) return 'O';
        if (strpos($pillar, 'Resilience') !== false) return 'R';
        if (strpos($pillar, 'Exploration') !== false) return 'E';
        return '';
    }

    $total_targets = 0;
    $completed = 0;
    $in_progress = 0;
    $overall_percent = 0;
    $level_title = '';
    $level_icon = '';
    $focusKey = null;
    $pillarStats = array();
    $pillarOrder = array('C', 'O', 'R', 'E');
    $rotations = array(-135, -45, 45, 135);
    $radius = 70;
    $circumference = 2 * M_PI * $radius;
    $quarter = $circumference / 4;
    $gap = 6;
    $segLen = $quarter - $gap;

    if (!isset($error) && isset($targets)) {
        $total_targets = count($targets);

        foreach ($pillarOrder as $key) {
            $pillarStats[$key] = array('total' => 0, 'completed' => 0);
        }

        foreach ($targets as $t) {
            $matrix_data = isset($matrix[$t['id']]) ? $matrix[$t['id']] : null;
            $pKey = getPillarKey($t['pillar']);
            $isDone = false;

            if ($matrix_data) {
                if ($matrix_data['approved_count'] >= $t['target_qty']) {
                    $completed++;
                    $isDone = true;
                } else if ($matrix_data['approved_count'] + $matrix_data['pending_count'] > 0) {
                    $in_progress++;
                }
            }

            if ($pKey && isset($pillarStats[$pKey])) {
                $pillarStats[$pKey]['total']++;
                if ($isDone) {
                    $pillarStats[$pKey]['completed']++;
                }
            }
        }

        $overall_percent = $total_targets > 0 ? round(($completed / $total_targets) * 100) : 0;

        if ($overall_percent >= 100) {
            $level_title = 'CORE Champion';
            $level_icon = '🏆';
        } else if ($overall_percent >= 75) {
            $level_title = 'CORE Achiever';
            $level_icon = '⭐';
        } else if ($overall_percent >= 40) {
            $level_title = 'CORE Builder';
            $level_icon = '🔥';
        } else if ($overall_percent > 0) {
            $level_title = 'CORE Explorer';
            $level_icon = '🌱';
        } else {
            $level_title = 'Just Getting Started';
            $level_icon = '👋';
        }

        $lowestRatio = 1.01;
        foreach ($pillarStats as $key => $ps) {
            if ($ps['total'] > 0) {
                $ratio = $ps['completed'] / $ps['total'];
                if ($ratio < $lowestRatio) {
                    $lowestRatio = $ratio;
                    $focusKey = $key;
                }
            }
        }
    }
    ?>

    <div class="tracker-card">
        <div class="tracker-header">
            <div class="header-top">
                <div>
                    <h2>My CORE Progress</h2>
                    <p>Track your submissions and fulfill your pillar requirements.</p>

                    <?php if(isset($student)): ?>
                    <div class="profile-badge">
                        <strong><?php echo $student['nama']; ?></strong>
                        &bull; NIS: <?php echo $student['nis']; ?>
                        <?php if(isset($kelas)): ?>
                            &bull; Class: <?php echo $kelas['nama']; ?> (Grade <?php echo $kelas['tingkat']; ?>)
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>

                    <?php if(!isset($error) && $total_targets > 0): ?>
                    <div class="level-tag">
                        <span class="level-icon"><?php echo $level_icon; ?></span>
                        <span><?php echo $level_title; ?></span>
                    </div>
                    <?php endif; ?>
                </div>

                <?php if(!isset($error) && $total_targets > 0): ?>
                <div class="compass-wrap">
                    <svg viewBox="0 0 200 200" class="compass-svg">
                        <?php foreach ($pillarOrder as $i => $key):
                            $def = $pillarDefs[$key];
                            $ps = $pillarStats[$key];
                            $percent = $ps['total'] > 0 ? $ps['completed'] / $ps['total'] : 0;
                            $fillLen = round($segLen * $percent, 2);
                            $rotate = $rotations[$i];
                        ?>
                        <circle cx="100" cy="100" r="<?php echo $radius; ?>" fill="none"
                            stroke="rgba(255,255,255,0.18)" stroke-width="14"
                            stroke-dasharray="<?php echo $segLen; ?> <?php echo $circumference - $segLen; ?>"
                            transform="rotate(<?php echo $rotate; ?> 100 100)" />
                        <circle cx="100" cy="100" r="<?php echo $radius; ?>" fill="none"
                            stroke="<?php echo $def['color']; ?>" stroke-width="14" stroke-linecap="round"
                            stroke-dasharray="<?php echo $fillLen; ?> <?php echo $circumference - $fillLen; ?>"
                            transform="rotate(<?php echo $rotate; ?> 100 100)" class="compass-arc" />
                        <?php endforeach; ?>
                        <circle cx="100" cy="100" r="52" fill="#3d0818" />
                        <text x="100" y="94" text-anchor="middle" class="compass-percent"><?php echo $overall_percent; ?>%</text>
                        <text x="100" y="114" text-anchor="middle" class="compass-caption"><?php echo $completed; ?>/<?php echo $total_targets; ?> done</text>

                        <text x="100" y="16" text-anchor="middle" class="compass-label">C</text>
                        <text x="186" y="105" text-anchor="middle" class="compass-label">O</text>
                        <text x="100" y="196" text-anchor="middle" class="compass-label">R</text>
                        <text x="14" y="105" text-anchor="middle" class="compass-label">E</text>
                    </svg>
                    <?php if ($focusKey): ?>
                    <div class="focus-hint">Focus next: <?php echo $pillarDefs[$focusKey]['icon']; ?> <?php echo $pillarDefs[$focusKey]['label']; ?></div>
                    <?php elseif ($overall_percent >= 100): ?>
                    <div class="focus-hint">All pillars complete. Amazing work! 🎉</div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="tracker-body">

            <?php if(isset($error)): ?>
                <div class="error-state">
                    <h3>Authentication Issue</h3>
                    <p><?php echo $error; ?></p>
                </div>
            <?php else: ?>

                <?php if (!empty($targets)): ?>
                <div class="pillar-strip">
                    <button type="button" class="pillar-chip active" data-filter="all" onclick="filterPillar('all')" style="--pillar-color: #c2284f;">
                        <span class="chip-icon">🧭</span>
                        <span class="chip-label">All Pillars</span>
                        <span class="chip-count"><?php echo $completed; ?>/<?php echo $total_targets; ?></span>
                    </button>
                    <?php foreach ($pillarOrder as $key):
                        $def = $pillarDefs[$key];
                        $ps = $pillarStats[$key];
                        $pct = $ps['total'] > 0 ? round(($ps['completed'] / $ps['total']) * 100) : 0;
                    ?>
                    <button type="button" class="pillar-chip" data-filter="<?php echo $key; ?>" onclick="filterPillar('<?php echo $key; ?>')" style="--pillar-color: <?php echo $def['color']; ?>;">
                        <span class="chip-icon"><?php echo $def['icon']; ?></span>
                        <span class="chip-label"><?php echo $def['label']; ?></span>
                        <span class="chip-count"><?php echo $ps['completed']; ?>/<?php echo $ps['total']; ?></span>
                        <span class="chip-bar"><span class="chip-bar-fill" style="width: <?php echo $pct; ?>%;"></span></span>
                    </button>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <div class="target-list">
                    <?php if (empty($targets)): ?>
                        <div class="error-state">
                            <p>No CORE targets assigned for your grade level.</p>
                        </div>
                    <?php endif; ?>

                    <?php foreach($targets as $t):
                        $pKey = getPillarKey($t['pillar']);
                        $pClass = $pKey ? 'pillar-' . $pKey : '';
                        $pIcon = $pKey ? $pillarDefs[$pKey]['icon'] : '❔';
                        $matrix_data = isset($matrix[$t['id']]) ? $matrix[$t['id']] : null;

                        $approved = 0;
                        $pending = 0;
                        $statusHtml = '<span class="status-badge status-empty">⭕ Not Started</span>';

                        if ($matrix_data) {
                            $approved = $matrix_data['approved_count'];
                            $pending = $matrix_data['pending_count'];

                            if ($approved >= $t['target_qty']) {
                                $statusHtml = '<span class="status-badge status-completed">✅ Completed</span>';
                            } else if ($approved + $pending > 0) {
                                $statusHtml = '<span class="status-badge status-progress">🕒 In Progress ('.$approved.'/'.$t['target_qty'].')</span>';
                            } else {
                                $statusHtml = '<span class="status-badge status-rejected">⚠️ Needs Revision</span>';
                            }
                        }

                        $progressPct = $t['target_qty'] > 0 ? min(100, round(($approved / $t['target_qty']) * 100)) : 0;
                    ?>

                    <div class="target-item <?php echo $pClass; ?>" data-pillar="<?php echo $pKey; ?>">
                        <div class="target-info">
                            <div class="target-title"><span class="target-icon"><?php echo $pIcon; ?></span> <?php echo $t['component']; ?></div>
                            <div class="target-meta">
                                <span><strong>Pillar:</strong> <?php echo $t['pillar']; ?></span>
                                <span><strong>Requirement:</strong> <?php echo $t['requirement']; ?></span>
                                <span><strong>Required:</strong> <?php echo $t['target_qty']; ?></span>
                                <span><strong>Type:</strong> <?php echo $t['target_level'] == 'M' ? 'Mandatory' : 'Encouraged'; ?></span>
                            </div>

                            <div class="mini-progress">
                                <div class="mini-progress-fill" style="width: <?php echo $progressPct; ?>%;"></div>
                            </div>

                            <!-- Submit Evidence UI -->
                            <div class="submit-container">
                                <button type="button" class="btn-submit" onclick="toggleSubmitForm(<?php echo $t['id']; ?>)">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.2 15c.7-1.2 1-2.5.7-3.9-.6-2-2.4-3.5-4.4-3.5h-1.2c-.7-3-3.2-5.2-6.2-5.6-3-.3-5.9 1.3-7.3 4-1.2 2.5-1 6.5.5 8.8m8.7-1.6V21"/><path d="M16 16l-4-4-4 4"/></svg>
                                    Submit Evidence
                                </button>
                                <div id="submit-form-<?php echo $t['id']; ?>" class="submit-form" style="display: none;">
                                    <input type="text" id="title_<?php echo $t['id']; ?>" placeholder="Evidence Title..." class="input-link" style="max-width: 150px;" required>
                                    <input type="url" id="file_link_<?php echo $t['id']; ?>" placeholder="Enter Document or Google Drive Link..." class="input-link" required>
                                    <button type="button" id="btn-send-<?php echo $t['id']; ?>" class="btn-send" onclick="submitEvidence(<?php echo $t['id']; ?>)">Send</button>
                                    <div id="msg-<?php echo $t['id']; ?>" class="submission-message"></div>
                                </div>
                            </div>
                        </div>

                        <div class="target-status">
                            <?php echo $statusHtml; ?>

                            <div class="submissions-list" id="submissions-list-<?php echo $t['id']; ?>">
                                <?php if ($matrix_data && !empty($matrix_data['submissions'])): ?>
                                    <?php
                                    $count = 1;
                                    foreach($matrix_data['submissions'] as $sub):
                                        if ($sub['file_link']):
                                            $linkColor = $sub['status'] == 'pending' ? 'style="border-color:#fcd34d; color:#d97706; background:#fffbeb;"' : '';
                                    ?>
                                        <a href="<?php echo $sub['file_link']; ?>" target="_blank" class="evidence-link" <?php echo $linkColor; ?>>
                                            <?php echo !empty($sub['title']) ? $sub['title'] : 'Submission ' . $count; ?>
                                            <?php if($sub['status'] == 'pending') echo '(Pending)'; ?>
                                        </a>
                                    <?php else: ?>
                                        <span class="manual-tag">
                                            <?php echo !empty($sub['title']) ? $sub['title'] : 'Manual Entry ' . $count; ?>
                                        </span>
                                    <?php
                                        endif;
                                        $count++;
                                    endforeach;
                                    ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>

                </div>
            <?php endif; ?>

        </div>
    </div>

    <script>
    function toggleSubmitForm(id) {
        const form = document.getElementById('submit-form-' + id);
        if (form.style.display === 'none') {
            form.style.display = 'flex';
        } else {
            form.style.display = 'none';
        }
    }

    function filterPillar(key) {
        document.querySelectorAll('.pillar-chip').forEach(chip => {
            chip.classList.toggle('active', chip.dataset.filter === key);
        });
        document.querySelectorAll('.target-item').forEach(item => {
            const show = key === 'all' || item.dataset.pillar === key;
            item.style.display = show ? '' : 'none';
        });
    }

    function celebrate() {
        if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            return;
        }
        const colors = ['#c2284f', '#d6336c', '#9abc3c', '#c5dc7f', '#f59e0b'];
        for (let i = 0; i < 24; i++) {
            const el = document.createElement('div');
            el.className = 'confetti-piece';
            el.style.left = Math.random() * 100 + 'vw';
            el.style.background = colors[Math.floor(Math.random() * colors.length)];
            el.style.animationDuration = (2 + Math.random() * 1.5) + 's';
            el.style.animationDelay = (Math.random() * 0.3) + 's';
            document.body.appendChild(el);
            setTimeout(() => el.remove(), 4000);
        }
    }

    function submitEvidence(targetId) {
        const titleInput = document.getElementById('title_' + targetId);
        const linkInput = document.getElementById('file_link_' + targetId);
        const title = titleInput.value.trim();
        const link = linkInput.value.trim();
        const msgDiv = document.getElementById('msg-' + targetId);

        if (!title || !link) {
            msgDiv.textContent = 'Please enter both a title and a valid link.';
            msgDiv.className = 'submission-message msg-error';
            return;
        }

        const btn = document.getElementById('btn-send-' + targetId);
        const originalText = btn.textContent;
        btn.textContent = 'Sending...';
        btn.disabled = true;

        const formData = new FormData();
        formData.append('id_siswa', '<?php echo isset($student) ? $student['id'] : ""; ?>');
        formData.append('id_kelas', '<?php echo isset($kelas) ? $kelas['id'] : ""; ?>');
        formData.append('target_id', targetId);
        formData.append('title', title);
        formData.append('file_link', link);

        fetch('<?php echo base_url('core_lti/submit_target'); ?>', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            btn.textContent = originalText;
            btn.disabled = false;

            if (data.status === 'success') {
                msgDiv.textContent = data.message;
                msgDiv.className = 'submission-message msg-success';
                titleInput.value = '';
                linkInput.value = '';
                celebrate();

                setTimeout(() => {
                    toggleSubmitForm(targetId);
                    msgDiv.textContent = '';
                }, 4000);

                // Append new submission visually
                const listDiv = document.getElementById('submissions-list-' + targetId);
                if (listDiv) {
                    const newLink = document.createElement('a');
                    newLink.href = data.file_link;
                    newLink.target = '_blank';
                    newLink.className = 'evidence-link';
                    newLink.textContent = title + ' (Pending)';
                    newLink.style.borderColor = '#fcd34d';
                    newLink.style.color = '#d97706';
                    newLink.style.background = '#fffbeb';
                    listDiv.appendChild(newLink);
                }
            } else {
                msgDiv.textContent = data.message;
                msgDiv.className = 'submission-message msg-error';
            }
        })
        .catch(error => {
            btn.textContent = originalText;
            btn.disabled = false;
            msgDiv.textContent = 'An error occurred. Please try again.';
            msgDiv.className = 'submission-message msg-error';
            console.error('Error:', error);
        });
    }
    </script>
</body>
</html>