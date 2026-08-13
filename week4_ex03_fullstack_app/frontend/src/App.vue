<template>
  <div class="container">
    <h1>JobBoard ZA</h1>
    <PostJobForm @add-job="createJob" />
    <JobList :jobs="jobs" @delete-job="deleteJob" @update-job="updateJob" />
  </div>
</template>

<script setup>
import { ref, onMounted } from "vue";
import axios from "axios";
import JobList from "./components/JobList.vue";
import PostJobForm from "./components/PostJobForm.vue";

const API_URL = import.meta.env.VITE_API_URL || "http://localhost:5000";
const jobs = ref([]);

const fetchJobs = async () => {
  const res = await axios.get(`${API_URL}/jobs`);
  jobs.value = res.data;
};

const createJob = async (newJob) => {
  const res = await axios.post(`${API_URL}/jobs`, newJob);
  jobs.value.unshift(res.data);
};

const updateJob = async (updatedJob) => {
  await axios.put(`${API_URL}/jobs/${updatedJob.id}`, updatedJob);
  const idx = jobs.value.findIndex((j) => j.id === updatedJob.id);
  if (idx !== -1) jobs.value[idx] = updatedJob;
};

const deleteJob = async (id) => {
  await axios.delete(`${API_URL}/jobs/${id}`);
  jobs.value = jobs.value.filter((j) => j.id !== id);
};

onMounted(fetchJobs);
</script>
