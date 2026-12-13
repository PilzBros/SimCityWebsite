// Pops a window
function PopWin(url, name, props) {
	open(url, name, props);
}

function PopRateSimPage(simPage_id) {
	PopWin("/mysimpage/rate_simpage.php?simPage_id=" + simPage_id, "RateSimpage" + simPage_id, "width=400,height=200,resizable=1,scrollbars=1,status=0,toolbar=0");
}

function PopMailSimPage(simPage_id) {
	PopWin("/mysimpage/email_simpage.php?simPage_id=" + simPage_id, "MailSimpage" + simPage_id, "width=400,height=395,resizable=1,scrollbars=1,status=0,toolbar=0");
}

function PopLinkedSimPages(linked_id, type, exchange_id) {
	PopWin("/mysimpage/linked_simpages.php?linked_id=" + linked_id + "&type=" + type + "&exchange_id=" + exchange_id, "LinkedSimPages" + linked_id + type + exchange_id, "width=400,height=300,resizable=1,scrollbars=1,status=0,toolbar=0");
}

function PopReportSimPage(simPage_id) {
	PopWin("/mysimpage/report_simpage.php?report=true&simPage_id=" + simPage_id, "ReportSimpage" + simPage_id, "width=360,height=315,resizable=1,scrollbars=1,status=0,toolbar=0");
}

function PopAddSimPage(simPage_id) {
	PopWin("/mysimpage/add_simpage.php?simPage_id=" + simPage_id, "AddSimpage" + simPage_id, "width=300,height=415,resizable=1,scrollbars=1,status=0,toolbar=0");
}

function PopAddExchAsset(asset_id, exchange_id) {
	PopWin("/mysimpage/add_exch_asset.php?asset_id=" + asset_id + "&exchange_id=" + exchange_id, "AddExchAsset" + asset_id + exchange_id, "width=325,height=415,resizable=1,scrollbars=1,status=0,toolbar=0");
}

function PopSortSimList(simList_id, openItemID) {
	PopWin("/mysimpage/admin/simlist_sort.php?simList_id=" + simList_id + "&openItemID=" + openItemID, "SortSimList" + simList_id, "width=300,height=300,resizable=1,scrollbars=1,status=0,toolbar=0");
}

function PopSortFavSimPage(openItemID) {
	PopWin("/mysimpage/admin/fav_simpage_sort.php?openItemID=" + openItemID, "SortFavSimPage", "width=300,height=300,resizable=1,scrollbars=1,status=0,toolbar=0");
}

function PopEditFavSimPage(openItemID) {
	PopWin("/mysimpage/admin/fav_simpage_edit.php?openItemID=" + openItemID, "EditFavSimPage", "width=325,height=326,resizable=1,scrollbars=1,status=0,toolbar=0");
}