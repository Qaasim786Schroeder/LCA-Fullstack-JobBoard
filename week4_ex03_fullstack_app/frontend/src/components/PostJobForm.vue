<template>
  <form @submit.prevent="handleSubmit" class="post-job-form">
    <h2>Post a New Job</h2>
    <div class="form-group">
      <input v-model="form.title" placeholder="Job Title" required />
    </div>
    <div class="form-group">
      <input v-model="form.company" placeholder="Company Name" required />
    </div>
    <div class="form-group">
      <input v-model="form.location" placeholder="Location" required />
    </div>
    <div class="form-group">
      <textarea
        v-model="form.description"
        placeholder="Job Description"
        required
      ></textarea>
    </div>
    <button type="submit">Add Job</button>
  </form>
</template>

<script setup>
import { ref } from "vue";

const emit = defineEmits(["add-job"]);

const form = ref({
  title: "",
  company: "",
  location: "",
  description: "",
});

const handleSubmit = () => {
  emit("add-job", { ...form.value });
  form.value = { title: "", company: "", location: "", description: "" };
};
</script>

<style scoped>
.post-job-form {
  margin-bottom: 2rem;
  padding: 1.5rem;
  border: 1px solid #ccc;
  border-radius: 8px;
}
.form-group {
  margin-bottom: 1rem;
}
input,
textarea {
  width: 100%;
  padding: 0.5rem;
  box-sizing: border-box;
}
button {
  padding: 0.5rem 1rem;
  background-color: #42b983;
  color: white;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}
</style>
