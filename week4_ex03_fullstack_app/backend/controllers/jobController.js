const Job = require("../models/jobModel");

exports.getJobs = async (req, res) => {
  try {
    const jobs = await Job.getAll();
    res.status(200).json(jobs);
  } catch (error) {
    res
      .status(500)
      .json({ message: "Error retrieving jobs", error: error.message });
  }
};

exports.getJobById = async (req, res) => {
  try {
    const job = await Job.getById(req.params.id);
    if (!job) return res.status(404).json({ message: "Job not found" });
    res.status(200).json(job);
  } catch (error) {
    res
      .status(500)
      .json({ message: "Error fetching job", error: error.message });
  }
};

exports.createJob = async (req, res) => {
  const { title, company, location, description } = req.body;
  if (!title || !company || !location || !description) {
    return res.status(400).json({ message: "All fields are required" });
  }
  try {
    const newJob = await Job.create(title, company, location, description);
    res.status(201).json(newJob);
  } catch (error) {
    res
      .status(500)
      .json({ message: "Error creating job", error: error.message });
  }
};

exports.updateJob = async (req, res) => {
  const { id } = req.params;
  const { title, company, location, description } = req.body;
  try {
    const updatedJob = await Job.update(
      id,
      title,
      company,
      location,
      description,
    );
    res.status(200).json(updatedJob);
  } catch (error) {
    res
      .status(500)
      .json({ message: "Error updating job", error: error.message });
  }
};

exports.deleteJob = async (req, res) => {
  const { id } = req.params;
  try {
    await Job.remove(id);
    res.status(200).json({ message: "Job deleted successfully", id });
  } catch (error) {
    res
      .status(500)
      .json({ message: "Error deleting job", error: error.message });
  }
};
