// Pops a window
function PopWin(url, name, props) {
	open(url, name, props);
}

// Opens asset details
function DetailSCAsset(assetID, assetType) {
	PopWin("detail/detail.php?assetType=" + assetType + "&assetID=" + assetID, "Details" + assetID + assetType, "width=663,height=495,resizable=1,scrollbars=1,status=0,toolbar=0");
}