function findDuplicateAssets(assetRows) {
  const tags = assetRows.map((row) => row.asset_tag);
  const duplicates = tags.filter((tag, index) => tags.indexOf(tag) !== index);
  return [...new Set(duplicates)]; // unique duplicates
}

module.exports = { findDuplicateAssets };
