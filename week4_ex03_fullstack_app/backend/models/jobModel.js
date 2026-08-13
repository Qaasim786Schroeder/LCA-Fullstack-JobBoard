const db = require("../config/db");

const Job = {
  getAll: async () => {
    const [rows] = await db.query(
      "SELECT * FROM jobs ORDER BY created_at DESC",
    );
    return rows;
  },
  getById: async (id) => {
    const [rows] = await db.query("SELECT * FROM jobs WHERE id = ?", [id]);
    return rows[0];
  },
  create: async (title, company, location, description) => {
    const [result] = await db.query(
      "INSERT INTO jobs (title, company, location, description) VALUES (?, ?, ?, ?)",
      [title, company, location, description],
    );
    return { id: result.insertId, title, company, location, description };
  },
  update: async (id, title, company, location, description) => {
    await db.query(
      "UPDATE jobs SET title = ?, company = ?, location = ?, description = ? WHERE id = ?",
      [title, company, location, description, id],
    );
    return { id, title, company, location, description };
  },
  remove: async (id) => {
    const [result] = await db.query("DELETE FROM jobs WHERE id = ?", [id]);
    return result;
  },
};

module.exports = Job;
