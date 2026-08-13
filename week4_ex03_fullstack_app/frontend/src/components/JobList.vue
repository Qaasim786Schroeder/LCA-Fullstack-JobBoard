<template>
  <div class="job-list">
    <h2>Available Jobs</h2>
    <div v-for="job in jobs" :key="job.id" class="job-card">
      <div v-if="editingId === job.id">
        <input v-model="editData.title" placeholder="Title" />
        <input v-model="editData.company" placeholder="Company" />
        <input v-model="editData.location" placeholder="Location" />
        <textarea
          v-model="editData.description"
          placeholder="Description"
        ></textarea>
        <button @click="saveEdit(job.id)">Save</button>
        <button @click="editingId = null">Cancel</button>
      </div>
      <div v-else>
        <h3>{{ job.title }}</h3>
        <p>
          <strong>{{ job.company }}</strong> — {{ job.location }}
        </p>
        <p>{{ job.description }}</p>
        <button @click="startEdit(job)">Edit</button>
        <button @click="$emit('delete-job', job.id)">Delete</button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from "vue";
const props = defineProps({ jobs: Array });
const emit = defineEmits(["delete-job", "update-job"]);

const editingId = ref(null);
const editData = ref({ title: "", company: "", location: "", description: "" });

const startEdit = (job) => {
  editingId.value = job.id;
  editData.value = { ...job };
};

const saveEdit = (id) => {
  emit("update-job", { id, ...editData.value });
  editingId.value = null;
};
</script>
