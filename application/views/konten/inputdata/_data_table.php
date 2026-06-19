<?php
/**
 * Template tampilan data input (dipakai bersama oleh semua halaman datamasuk).
 * Variabel yang diharapkan di-set sebelum memuat view ini:
 *   $title           string  label, mis. 'AWLR'
 *   $rows            array   hasil ->result()
 *   $sensor_count    int     jumlah kolom sensor
 *   $logger_action   string  action form cari logger
 *   $date_action     string  action form cari tanggal ('' = tanpa form tanggal)
 *   $refresh_action  string  action form refresh
 *   $tgl_key         string  key session tanggal terpilih ('' jika tidak ada)
 *   $completeness    bool    tampilkan kartu persentase + data hilang
 *   $date_today_only bool    basis kelengkapan = hari ini (tanpa pemilih tanggal)
 *   $note            string  catatan kecil di bawah judul (opsional)
 */
	$cur_log = $this->session->userdata('log_id');
	if (!empty($date_today_only)) {
		$cur_tgl = date('Y-m-d');
	} else {
		$cur_tgl = !empty($tgl_key) ? $this->session->userdata($tgl_key) : '';
	}
	$note = isset($note) ? $note : '';

	// ---------- Status perbaikan logger yang sedang dipilih ----------
	$logger_dipilih   = !empty($cur_log);
	$status_perbaikan = 0;
	if ($logger_dipilih) {
		$rowlog = $this->db->where('id_logger', $cur_log)->get('t_logger')->row();
		$status_perbaikan = ($rowlog && isset($rowlog->status_perbaikan) && $rowlog->status_perbaikan == 1) ? 1 : 0;
	}

	// ---------- Hitung kelengkapan & data hilang ----------
	$has_detail = false; $missing_ranges = array(); $missing_count = 0;
	$expected = 1440; $masuk = count($rows); $pct = 0; $pct_disp = 0; $bar_w = 0;
	$level = 'low'; $cutoff = ''; $hilang_val = 0;

	if (!empty($completeness)) {
		$full  = 1440;
		$today = date('Y-m-d');
		if ($cur_tgl === '' || $cur_tgl === false) {
			$expected = $full;
		} elseif ($cur_tgl === $today) {
			$expected = (int)date('H') * 60 + (int)date('i') + 1;
			$cutoff   = date('H:i');
		} elseif ($cur_tgl > $today) {
			$expected = 0;
		} else {
			$expected = $full;
		}

		$pct      = $expected > 0 ? ($masuk / $expected) * 100 : 0;
		$pct_disp = round($pct, 1);
		$bar_w    = min(100, $pct);
		$level    = $pct >= 90 ? 'good' : ($pct >= 60 ? 'warn' : 'low');

		$has_detail = ($cur_tgl !== '' && $cur_tgl !== false && $expected > 0);
		if ($has_detail) {
			$present = array();
			foreach ($rows as $r) {
				if (empty($r->waktu)) continue;
				$ts = strtotime($r->waktu);
				if ($ts === false) continue;
				$present[(int)date('G',$ts)*60 + (int)date('i',$ts)] = true;
			}
			$start = null;
			for ($m = 0; $m < $expected; $m++) {
				$miss = !isset($present[$m]);
				if ($miss && $start === null) $start = $m;
				if (!$miss && $start !== null) { $missing_ranges[] = array($start, $m-1); $start = null; }
			}
			if ($start !== null) $missing_ranges[] = array($start, $expected-1);
		}
		foreach ($missing_ranges as $rg) $missing_count += ($rg[1]-$rg[0]+1);
		$hilang_val = $has_detail ? $missing_count : max(0, $expected - $masuk);
	}
?>
<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Data <?php echo html_escape($title); ?></title>
	<style>
		:root{
			--bg:#f4f6f9; --card:#ffffff; --primary:#1565c0; --primary-d:#0d47a1;
			--text:#1f2933; --muted:#6b7280; --border:#e3e8ef; --head:#1565c0;
			--row-alt:#f7f9fc; --row-hover:#eaf2fd;
		}
		*{box-sizing:border-box}
		body{margin:0; background:var(--bg); color:var(--text);
			font-family:"Segoe UI",Roboto,Helvetica,Arial,sans-serif; font-size:14px;}
		.wrap{max-width:1200px; margin:0 auto; padding:24px 16px 48px}
		.page-head{display:flex; align-items:center; gap:12px; margin-bottom:4px}
		.page-head h1{font-size:22px; margin:0; font-weight:600}
		.badge{display:inline-flex; align-items:center; gap:6px; background:#e8f0fe;
			color:var(--primary-d); border-radius:999px; padding:4px 12px; font-size:12px; font-weight:600;}
		.sub{color:var(--muted); font-size:13px; margin:2px 0 16px}
		.sub b{color:var(--text)}
		.note{color:var(--muted); font-size:12px; margin:-8px 0 16px; font-style:italic}

		.stats{display:flex; flex-wrap:wrap; gap:12px; margin-bottom:20px}
		.stat{background:var(--card); border:1px solid var(--border); border-radius:12px;
			padding:14px 16px; box-shadow:0 1px 3px rgba(16,24,40,.04); min-width:150px;}
		.stat-grow{flex:1 1 320px}
		.stat-label{font-size:12px; font-weight:600; color:var(--muted); margin-bottom:6px}
		.stat-value{font-size:22px; font-weight:700; color:var(--text)}
		.stat-unit{font-size:14px; font-weight:600; color:var(--muted)}
		.bar-row{display:flex; align-items:center; gap:10px}
		.bar{flex:1; height:12px; background:#eef2f7; border-radius:999px; overflow:hidden}
		.bar-fill{height:100%; border-radius:999px; transition:width .4s ease}
		.bar-fill.good{background:#16a34a} .bar-fill.warn{background:#f59e0b} .bar-fill.low{background:#dc2626}
		.bar-pct{font-size:18px; font-weight:700; min-width:58px; text-align:right}
		.bar-pct.good{color:#16a34a} .bar-pct.warn{color:#d97706} .bar-pct.low{color:#dc2626}

		.missing-card{background:var(--card); border:1px solid var(--border); border-radius:12px;
			box-shadow:0 1px 3px rgba(16,24,40,.04); margin-bottom:20px; overflow:hidden;}
		.missing-card summary{list-style:none; cursor:pointer; padding:13px 16px; display:flex;
			align-items:center; justify-content:space-between; gap:10px; user-select:none;}
		.missing-card summary::-webkit-details-marker{display:none}
		.missing-card summary:hover{background:var(--row-alt)}
		.ms-title{font-size:14px; font-weight:600; color:var(--text)}
		.ms-title b{color:#dc2626}
		.ms-hint{font-size:12px; color:var(--muted)}
		.missing-body{display:flex; flex-wrap:wrap; gap:6px; padding:4px 16px 16px; max-height:240px; overflow-y:auto;}
		.miss-chip{display:inline-flex; align-items:center; background:#fef2f2; color:#b91c1c;
			border:1px solid #fecaca; border-radius:7px; padding:4px 9px; font-size:12px; font-weight:600;
			font-variant-numeric:tabular-nums; white-space:nowrap;}
		.miss-chip .dash{margin:0 3px; color:#ef4444}
		.all-ok{color:#16a34a; font-weight:600; font-size:14px; padding:4px 0}

		.toolbar{display:flex; flex-wrap:wrap; gap:12px; align-items:flex-end;
			background:var(--card); border:1px solid var(--border); border-radius:12px;
			padding:16px; margin-bottom:20px; box-shadow:0 1px 3px rgba(16,24,40,.04);}
		.field{display:flex; flex-direction:column; gap:6px}
		.field label{font-size:12px; font-weight:600; color:var(--muted)}
		.field input[type=text], .field input[type=date]{border:1px solid var(--border); border-radius:8px;
			padding:9px 11px; font-size:14px; min-width:170px; outline:none; transition:border .15s,box-shadow .15s;}
		.field input:focus{border-color:var(--primary); box-shadow:0 0 0 3px rgba(21,101,192,.12)}
		form{display:flex; gap:8px; align-items:flex-end; margin:0}
		.btn{border:0; border-radius:8px; padding:10px 16px; font-size:13px; font-weight:600;
			cursor:pointer; color:#fff; background:var(--primary); transition:background .15s;}
		.btn:hover{background:var(--primary-d)}
		.btn.ghost{background:#eef2f7; color:var(--text)} .btn.ghost:hover{background:#e0e6ee}
		.btn.fix-off{background:#8B5E3C} .btn.fix-off:hover{background:#74492c}
		.btn.fix-on{background:#16a34a} .btn.fix-on:hover{background:#138a3e}
		.repair-badge{display:inline-flex; align-items:center; gap:6px; background:#8B5E3C; color:#fff;
			border-radius:999px; padding:4px 12px; font-size:12px; font-weight:600; margin-left:8px;}
		.spacer{flex:1 1 auto}

		.card{background:var(--card); border:1px solid var(--border); border-radius:12px;
			overflow:hidden; box-shadow:0 1px 3px rgba(16,24,40,.04);}
		.table-scroll{overflow-x:auto}
		table{border-collapse:collapse; width:100%; min-width:900px}
		thead th{background:var(--head); color:#fff; font-weight:600; font-size:12px;
			text-align:left; padding:11px 12px; white-space:nowrap; position:sticky; top:0;}
		tbody td{padding:9px 12px; border-bottom:1px solid var(--border); white-space:nowrap}
		tbody tr:nth-child(even){background:var(--row-alt)}
		tbody tr:hover{background:var(--row-hover)}
		td.num{text-align:right; font-variant-numeric:tabular-nums}
		td.time{color:var(--muted)}
		.logger-tag{display:inline-block; background:#e8f0fe; color:var(--primary-d);
			border-radius:6px; padding:2px 8px; font-weight:600; font-size:12px;}
		.empty{padding:48px 16px; text-align:center; color:var(--muted)}
		.empty .ic{font-size:38px; margin-bottom:8px}
		.count{font-size:12px; color:var(--muted)}
		.pager{display:flex; flex-wrap:wrap; gap:10px; align-items:center; justify-content:space-between;
			padding:10px 14px; border-top:1px solid var(--border);}
		.pager-btns{display:flex; flex-wrap:wrap; gap:4px; align-items:center}
		.pg-btn{border:1px solid var(--border); background:#fff; color:var(--text); border-radius:7px;
			padding:6px 11px; font-size:13px; font-weight:600; cursor:pointer; min-width:36px;
			transition:background .12s,border-color .12s,color .12s;}
		.pg-btn:hover:not(:disabled):not(.active){background:#eef2f7}
		.pg-btn.active{background:var(--primary); border-color:var(--primary); color:#fff; cursor:default}
		.pg-btn:disabled{opacity:.45; cursor:not-allowed}
		.pg-dots{color:var(--muted); padding:0 2px}
	</style>
</head>
<body>
<div class="wrap">

	<div class="page-head">
		<h1>Data Input <?php echo html_escape($title); ?></h1>
		<span class="badge"><?php echo html_escape($title); ?></span>
	</div>
	<div class="sub">
		ID Logger: <b><?php echo $cur_log ? html_escape($cur_log) : '—'; ?></b>
		<?php if (!empty($completeness)): ?>
			&nbsp;•&nbsp; Tanggal: <b><?php echo $cur_tgl ? html_escape($cur_tgl) : '—'; ?></b>
		<?php endif; ?>
		<?php if ($status_perbaikan): ?>
			<span class="repair-badge">🛠 Sedang Diperbaiki</span>
		<?php endif; ?>
	</div>
	<?php if ($note !== ''): ?><div class="note"><?php echo html_escape($note); ?></div><?php endif; ?>

	<?php if (!empty($completeness)): ?>
	<div class="stats">
		<div class="stat">
			<div class="stat-label">Data Masuk</div>
			<div class="stat-value"><?php echo $masuk; ?> <span class="stat-unit">/ <?php echo $expected; ?></span></div>
		</div>
		<div class="stat stat-grow">
			<div class="stat-label">Kelengkapan Data (per menit)<?php echo $cutoff ? ' — s/d '.html_escape($cutoff).' hari ini' : ''; ?></div>
			<div class="bar-row">
				<div class="bar"><div class="bar-fill <?php echo $level; ?>" style="width:<?php echo $bar_w; ?>%"></div></div>
				<div class="bar-pct <?php echo $level; ?>"><?php echo $pct_disp; ?>%</div>
			</div>
		</div>
		<div class="stat">
			<div class="stat-label">Data Hilang</div>
			<div class="stat-value"><?php echo $hilang_val; ?></div>
		</div>
	</div>

	<?php if ($has_detail): ?>
	<details class="missing-card" <?php echo $missing_count > 0 ? 'open' : ''; ?>>
		<summary>
			<span class="ms-title">⏱️ Detail Data Hilang — <b><?php echo $missing_count; ?></b> menit</span>
			<span class="ms-hint"><?php echo $missing_count > 0 ? 'jam:menit yang tidak ada data' : ''; ?></span>
		</summary>
		<div class="missing-body">
			<?php if ($missing_count === 0): ?>
				<div class="all-ok">✅ Lengkap — tidak ada data yang hilang.</div>
			<?php else: ?>
				<?php foreach ($missing_ranges as $rg):
					$a = sprintf('%02d:%02d', intdiv($rg[0],60), $rg[0]%60);
					$b = sprintf('%02d:%02d', intdiv($rg[1],60), $rg[1]%60);
				?>
					<span class="miss-chip"><?php echo $rg[0] === $rg[1] ? $a : $a.'<span class="dash">–</span>'.$b; ?></span>
				<?php endforeach; ?>
			<?php endif; ?>
		</div>
	</details>
	<?php endif; ?>
	<?php endif; /* completeness */ ?>

	<div class="toolbar">
		<?php echo form_open($logger_action); ?>
			<div class="field">
				<label for="logger_id">Id Logger</label>
				<input type="text" id="logger_id" name="logger_id" placeholder="cth. <?php echo html_escape($title); ?>-01"
					value="<?php echo html_escape($cur_log); ?>">
			</div>
			<button class="btn" name="btnlog" type="submit">Cari</button>
		<?php echo form_close(); ?>

		<?php if (!empty($date_action)): ?>
		<?php echo form_open($date_action); ?>
			<div class="field">
				<label for="tgl">Tanggal</label>
				<input type="date" id="tgl" name="tgl" value="<?php echo html_escape($cur_tgl); ?>">
			</div>
			<button class="btn" name="btntgl" type="submit">Cari</button>
		<?php echo form_close(); ?>
		<?php endif; ?>

		<div class="field">
			<label>Status Perbaikan</label>
			<?php if ($logger_dipilih): ?>
				<?php echo form_open('datamasuk/set_perbaikan'); ?>
					<input type="hidden" name="kembali" value="<?php echo html_escape($refresh_action); ?>">
					<button class="btn <?php echo $status_perbaikan ? 'fix-on' : 'fix-off'; ?>" type="submit">
						<?php echo $status_perbaikan ? '✓ Selesai Perbaikan' : '🛠 Set Sedang Diperbaiki'; ?>
					</button>
				<?php echo form_close(); ?>
			<?php else: ?>
				<button class="btn" type="button" disabled
					title="Pilih Id Logger dulu" style="opacity:.5;cursor:not-allowed">
					🛠 Set Sedang Diperbaiki
				</button>
			<?php endif; ?>
		</div>

		<div class="spacer"></div>

		<?php echo form_open($refresh_action); ?>
			<button class="btn ghost" name="btnrefresh" type="submit">↻ Refresh</button>
		<?php echo form_close(); ?>
	</div>

	<div class="card">
		<div class="table-scroll">
			<table>
				<thead>
					<tr>
						<th>Id Logger</th>
						<th>Waktu</th>
						<?php for($i=1; $i<=$sensor_count; $i++){ echo '<th>Sensor'.$i.'</th>'; } ?>
					</tr>
				</thead>
				<tbody>
				<?php if(empty($rows)): ?>
					<tr>
						<td colspan="<?php echo $sensor_count + 2; ?>">
							<div class="empty">
								<div class="ic">📭</div>
								<div>Tidak ada data untuk ditampilkan.</div>
							</div>
						</td>
					</tr>
				<?php else: ?>
					<?php foreach($rows as $row): ?>
						<tr class="data-row">
							<td><span class="logger-tag"><?php echo html_escape($row->code_logger); ?></span></td>
							<td class="time"><?php echo html_escape($row->waktu); ?></td>
							<?php for($i=1; $i<=$sensor_count; $i++){
								$col = 'sensor'.$i;
								$val = isset($row->$col) ? $row->$col : '';
								echo '<td class="num">'.html_escape($val).'</td>';
							} ?>
						</tr>
					<?php endforeach; ?>
				<?php endif; ?>
				</tbody>
			</table>
		</div>
		<?php if(!empty($rows)): ?>
			<div class="pager" id="pager">
				<div class="count" id="pageInfo">Total: <b><?php echo count($rows); ?></b> baris data</div>
				<div class="pager-btns" id="pagerBtns"></div>
			</div>
		<?php endif; ?>
	</div>

</div>

<script>
(function(){
	var PAGE_SIZE = 50;
	var rows = Array.prototype.slice.call(document.querySelectorAll('tbody tr.data-row'));
	if(!rows.length) return;
	var total = rows.length, pages = Math.ceil(total / PAGE_SIZE), current = 1;
	var info = document.getElementById('pageInfo'), btns = document.getElementById('pagerBtns');

	function makeBtn(label, page, opts){
		opts = opts || {};
		var b = document.createElement('button');
		b.type = 'button';
		b.className = 'pg-btn' + (opts.active ? ' active' : '');
		b.textContent = label;
		if(opts.disabled){ b.disabled = true; }
		else { b.addEventListener('click', function(){ go(page); }); }
		return b;
	}
	function pageList(){
		var set = {}; set[1] = 1; set[pages] = 1;
		for(var p = current-1; p <= current+1; p++){ if(p>=1 && p<=pages) set[p]=1; }
		return Object.keys(set).map(Number).sort(function(a,b){return a-b;});
	}
	function renderPager(){
		btns.innerHTML = '';
		btns.appendChild(makeBtn('‹ Prev', current-1, {disabled: current===1}));
		var list = pageList(), prev = 0;
		list.forEach(function(p){
			if(prev && p - prev > 1){
				var dots = document.createElement('span');
				dots.className = 'pg-dots'; dots.textContent = '…';
				btns.appendChild(dots);
			}
			btns.appendChild(makeBtn(String(p), p, {active: p===current}));
			prev = p;
		});
		btns.appendChild(makeBtn('Next ›', current+1, {disabled: current===pages}));
	}
	function go(page){
		current = Math.min(Math.max(1, page), pages);
		var start = (current-1) * PAGE_SIZE, end = start + PAGE_SIZE;
		rows.forEach(function(tr, i){ tr.style.display = (i >= start && i < end) ? '' : 'none'; });
		info.innerHTML = 'Menampilkan <b>' + (start+1) + '–' + Math.min(end, total) +
			'</b> dari <b>' + total + '</b> baris &nbsp;•&nbsp; Halaman ' + current + ' / ' + pages;
		renderPager();
	}
	go(1);
})();
</script>
</body>
</html>
