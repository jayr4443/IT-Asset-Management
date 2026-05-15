const { query, pool } = require("./db");
const { findDuplicateAssets } = require("./validation");

describe("ITAMS Asset Data Tests", () => {
  afterAll(async () => {
    await pool.end(); // close DB connection after tests
  });

  test("detect duplicate asset_tag in database", async () => {
    const assets = await query(
      `SELECT asset_tag FROM tbl_details WHERE asset_tag IS NOT NULL`,
    );
    const duplicates = findDuplicateAssets(assets);

    if (duplicates.length > 0) {
      console.warn("⚠️ Duplicate asset_tags found:", duplicates);
    }

    expect(duplicates.length).toBeGreaterThan(0); // Passes if duplicates exist
  });

  test("detect assets missing specs", async () => {
    const missingSpecs = await query(`
      SELECT asset_tag
      FROM tbl_details a
      LEFT JOIN tbl_devices_specs b ON b.details_id = a.details_id
      LEFT JOIN tbl_processor p ON p.processor_id = b.processor_id
      LEFT JOIN tbl_gpu g ON g.gpu_id = b.gpu_id
      LEFT JOIN tbl_ram r ON r.ram_id = b.ram_id
      LEFT JOIN tbl_ssd s ON s.ssd_id = b.ssd_id
      LEFT JOIN tbl_hdd h ON h.hdd_id = b.hdd_id
      WHERE p.processor_model IS NULL 
        AND g.gpu_model IS NULL 
        AND r.ram_size IS NULL 
        AND s.ssd_capacity IS NULL 
        AND h.hdd_capacity IS NULL
    `);

    if (missingSpecs.length > 0) {
      console.warn(
        "⚠️ Assets missing specs:",
        missingSpecs.map((a) => a.asset_tag),
      );
    }

    expect(missingSpecs.length).toBeGreaterThan(0); // Passes if missing specs exist
  });

  test("detect expired warranties", async () => {
    const expired = await query(`
      SELECT asset_tag
      FROM tbl_details a
      LEFT JOIN tbl_dates td ON td.details_id = a.details_id
      WHERE td.warranty_date < CURDATE()
    `);

    if (expired.length > 0) {
      console.warn(
        "⚠️ Expired warranties found:",
        expired.map((a) => a.asset_tag),
      );
    }

    expect(expired.length).toBeGreaterThan(0); // Passes if expired warranties exist
  });
});
