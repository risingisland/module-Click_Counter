<?php
/**
 * Module Name: Click Counter
 * Module ID: clickcounter
 * Description: Lists the top 10 most-clicked links tracked by Click Counter, with a link to manage all links.
 * Version: 1.0
 * Default W: 5
 * Default H: 4
 */

if (!defined('IN_GS')) { die('You cannot load this page directly.'); }

$i18n_m = dash_module_i18n('clickcounter');

// Unique scoped ID so styles don't bleed into other modules
$uid = 'gscc_dash_' . substr(md5(__FILE__), 0, 6);

// Check Click Counter plugin is active
$plugin_ok = function_exists('GSCC_get_top');

$top = [];

if ($plugin_ok) {
	try {
		$top = GSCC_get_top(10);
	} catch (\Throwable $e) {
		$top = [];
	}
}

$plugin_url = 'load.php?id=gs_Clicks';
?>

<style>
#<?php echo $uid ?> .gscc-dash-header {
	display: flex;
	align-items: center;
	justify-content: space-between;
	margin-bottom: 8px;
}
#<?php echo $uid ?> .gscc-dash-header h3 {
	margin: 0;
	display: flex;
	align-items: center;
	gap: 6px;
}
#<?php echo $uid ?> .gscc-dash-btn-view {
	display: inline-block;
	background: #0094f0;
	color: #fff;
	font-size: 12px;
	padding: 4px 10px;
	border-radius: 4px;
	text-decoration: none;
	white-space: nowrap;
}
#<?php echo $uid ?> .gscc-dash-btn-view:hover { background: #007acc; }
#<?php echo $uid ?> .gscc-dash-table-wrap { max-height: 260px; overflow-y: auto; }
#<?php echo $uid ?> .gscc-dash-table {
	width: 100%;
	border-collapse: collapse;
	font-size: 12px;
}
#<?php echo $uid ?> .gscc-dash-table th {
	text-align: left;
	padding: 5px 8px;
	border-bottom: 2px solid #eee;
	color: #888;
	font-weight: 600;
	white-space: nowrap;
	position: sticky;
	top: 0;
	background: #fff;
	z-index: 1;
}
#<?php echo $uid ?> .gscc-dash-table td {
	padding: 5px 8px;
	border-bottom: 1px solid #f3f3f3;
	vertical-align: middle;
}
#<?php echo $uid ?> .gscc-dash-table tr:last-child td { border-bottom: none; }
#<?php echo $uid ?> .gscc-dash-table tr:hover td { background: #fafafa; }
#<?php echo $uid ?> .gscc-dash-rank {
	color: #bbb;
	font-weight: 600;
	width: 20px;
}
#<?php echo $uid ?> .gscc-dash-item {
	font-weight: 500;
	color: #333;
	max-width: 180px;
	overflow: hidden;
	text-overflow: ellipsis;
	white-space: nowrap;
}
#<?php echo $uid ?> .gscc-dash-item a { color: #0094f0; text-decoration: none; }
#<?php echo $uid ?> .gscc-dash-item a:hover { text-decoration: underline; }
#<?php echo $uid ?> .gscc-dash-count {
	display: inline-block;
	padding: 2px 8px;
	border-radius: 10px;
	font-size: 11px;
	font-weight: 600;
	white-space: nowrap;
	background: #eef4ff;
	color: #2f6fd1;
}
#<?php echo $uid ?> .gscc-dash-empty {
	color: #bbb;
	font-style: italic;
	text-align: center;
	padding: 16px;
}
#<?php echo $uid ?> .gscc-dash-missing {
	color: #856404;
	background: #fff3cd;
	border: 1px solid #ffeeba;
	border-radius: 6px;
	padding: 10px 12px;
	font-size: 13px;
}
</style>

<div id="<?php echo $uid ?>">
	<div class="gscc-dash-header">
		<h3><svg xmlns="http://www.w3.org/2000/svg" style="vertical-align:middle;" width="24" height="24" viewBox="0 0 24 24" style="flex-shrink:0"><path d="M0 0h24v24H0z" fill="none"/><path fill="currentColor" d="M12 3a1 1 0 0 1 1 1v9.586l3.293-3.293a1 1 0 1 1 1.414 1.414l-5 5a1 1 0 0 1-1.414 0l-5-5a1 1 0 1 1 1.414-1.414L11 13.586V4a1 1 0 0 1 1-1zM5 19a1 1 0 0 1 1-1h12a1 1 0 1 1 0 2H6a1 1 0 0 1-1-1z"/></svg> <?php echo $i18n_m('gscc_lang_Title'); ?></h3>
		<?php if ($plugin_ok): ?>
		<a class="gscc-dash-btn-view" href="<?php echo $plugin_url; ?>"><?php echo $i18n_m('gscc_lang_View_All'); ?></a>
		<?php endif; ?>
	</div>

	<?php if (!$plugin_ok): ?>
		<p class="gscc-dash-missing">&#9888; <?php echo $i18n_m('gscc_lang_Plugin_Not_Active'); ?></p>
	<?php elseif (empty($top)): ?>
		<p class="gscc-dash-empty"><?php echo $i18n_m('gscc_lang_No_Downloads'); ?></p>
	<?php else: ?>
	<div class="gscc-dash-table-wrap">
		<table class="gscc-dash-table">
			<tr>
				<th><?php echo $i18n_m('gscc_lang_Rank'); ?></th>
				<th><?php echo $i18n_m('gscc_lang_Item'); ?></th>
				<th style="text-align:right"><?php echo $i18n_m('gscc_lang_Downloads'); ?></th>
			</tr>
			<?php foreach ($top as $i => $row):
				$rank  = $i + 1;
				$count = (int)$row['total'];
				$id	= GSCC_esc($row['object_id']);
			?>
			<tr>
				<td class="gscc-dash-rank"><?php echo $rank; ?></td>
				<td class="gscc-dash-item" title="<?php echo $id; ?>">
					<?php if (!empty($row['url'])): ?>
						<a href="<?php echo GSCC_esc($row['url']); ?>"><?php echo GSCC_esc($row['label']); ?></a>
					<?php else: ?>
						<?php echo $id; ?>
					<?php endif; ?>
				</td>
				<td style="text-align:right"><span class="gscc-dash-count"><?php echo $count; ?></span></td>
			</tr>
			<?php endforeach; ?>
		</table>
	</div>
	<?php endif; ?>
</div>
