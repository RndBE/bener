<style>
	/* ===== Dashboard modern restyle (frontend only) ===== */
	/* Catatan: JANGAN menimpa background #content — tema memakai gambar latar (bener.jpg). */
	.dash-wrap{ padding:14px 16px 28px; }

	.dash-head{
		display:flex; flex-wrap:wrap; align-items:center; justify-content:flex-end;
		gap:10px; margin-bottom:14px;
	}
	.dash-legend{ display:flex; flex-wrap:wrap; gap:8px; align-items:center; }
	.dash-legend span{
		display:inline-flex; align-items:center; gap:6px; font-size:11px; font-weight:600;
		color:#334155; background:#fff; border:1px solid #e3e8ef; border-radius:999px; padding:4px 10px;
	}
	.dash-legend i{ width:9px; height:9px; border-radius:50%; display:inline-block; }

	/* Kartu logger */
	.dash-modern .widget-box{
		background:#fff !important; border:1px solid #e6eaf0 !important; border-radius:10px !important;
		box-shadow:0 1px 2px rgba(16,24,40,.06) !important;
		overflow:hidden; margin-bottom:12px;
	}
	.dash-modern .widget-box .widget-box{ box-shadow:none !important; border-radius:8px !important; }

	/* Judul kartu (membawa warna status via inline style) */
	.dash-modern .widget-title{
		display:flex !important; align-items:center; gap:8px;
		padding:8px 12px !important; border:0 !important; min-height:0 !important; height:auto !important;
	}
	.dash-modern .widget-title .icon{
		display:inline-flex; align-items:center; justify-content:center;
		width:20px; height:20px; border-radius:6px; background:rgba(255,255,255,.22); color:#fff;
	}
	.dash-modern .widget-title .icon i{ color:#fff; font-size:12px; }
	.dash-modern .widget-title h5{
		margin:0 !important; flex:1; font-size:13px; font-weight:700; color:#fff;
		text-shadow:0 1px 2px rgba(0,0,0,.18);
		font-family:"Segoe UI",Roboto,Helvetica,Arial,sans-serif;
		white-space:nowrap; overflow:hidden; text-overflow:ellipsis;
	}
	.dash-modern .widget-title > div{ color:#fff !important; opacity:.92; font-size:11px !important; padding:0 !important; }

	/* Palet status profesional (timpa warna lama, makna tetap) */
	.dash-modern .widget-title[style*="98FB98"]{ background:#16a34a !important; }
	.dash-modern .widget-title[style*="FF6347"]{ background:#dc2626 !important; }
	.dash-modern .widget-title[style*="8B5E3C"]{ background:#8B5E3C !important; }

	/* Sub-kartu sensor (AVW) — judul tanpa warna status */
	.dash-modern .span3 .widget-title,
	.dash-modern .widget-title:not([style]){
		background:#f1f5f9 !important; border-bottom:1px solid #e6eaf0 !important;
	}
	.dash-modern .span3 .widget-title h5,
	.dash-modern .widget-title:not([style]) h5{ color:#0f172a; text-shadow:none; }
	.dash-modern .span3 .widget-title .icon,
	.dash-modern .widget-title:not([style]) .icon{ background:#e2e8f0; }
	.dash-modern .span3 .widget-title .icon i,
	.dash-modern .widget-title:not([style]) .icon i{ color:#475569; }

	/* Tabel data */
	.dash-modern .widget-content{ padding:0 !important; }
	.dash-modern .widget-content table{
		width:100%; border-collapse:collapse !important; margin:0 !important; font-size:13px;
		background:#fff !important;
	}
	.dash-modern .widget-content table th{
		background:#f8fafc !important; color:#475569 !important; font-weight:600; text-align:left;
		font-size:10.5px; letter-spacing:.03em; text-transform:uppercase;
		padding:6px 11px !important; border:0 !important; border-bottom:1px solid #e6eaf0 !important;
	}
	.dash-modern .widget-content table td{
		padding:6px 11px !important; border:0 !important; border-bottom:1px solid #eef2f7 !important;
		color:#1f2933; vertical-align:middle; font-size:12.5px;
	}
	.dash-modern .widget-content table tr:last-child td{ border-bottom:0 !important; }
	.dash-modern .widget-content table tr:hover td{ background:#f7f9fc; }
	.dash-modern .widget-content a{ color:#1565c0; font-weight:600; text-decoration:none; }
	.dash-modern .widget-content a:hover{ text-decoration:underline; }

	/* Rapikan grid bawaan */
	.dash-modern .row-fluid{ margin-bottom:0; }
</style>

<div id="content">
	<div id="content-header">
		<div id="breadcrumb">
			<a href="#"><i class="icon-home"></i> Home</a>
			<a href="#" class="current"><?php echo ucwords($this->uri->segment(1)); ?></a>
		</div>
	</div>

	<div class="dash-wrap">

		<div class="dash-head">
			<div class="dash-legend">
				<span><i style="background:#16a34a"></i> Normal</span>
				<span><i style="background:#dc2626"></i> Koneksi Terputus</span>
				<span><i style="background:#8B5E3C"></i> Sedang Diperbaiki</span>
			</div>
		</div>

		<div class="dash-modern">
			<div class="row-fluid">
				<?php if (isset($data_konten[0])) echo $data_konten[0]; ?>
				<?php if (isset($data_konten[1])) echo $data_konten[1]; ?>
			</div>
		</div>

	</div>
</div>
