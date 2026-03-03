<template>
  <div>
    <!-- Filters -->
    <div class="card shadow-sm border-0 mb-4">
      <div class="card-body">
        <div class="row g-3">
          <div class="col-md-3">
            <div class="input-group">
              <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
              <input 
                v-model="filters.search" 
                placeholder="Search projects..." 
                class="form-control border-start-0 ps-0"
              />
            </div>
          </div>
          <div class="col-md-3">
            <select v-model="filters.status" class="form-select">
              <option value="">All Statuses</option>
              <option value="pending">Pending</option>
              <option value="in_progress">In Progress</option>
              <option value="done">Done</option>
            </select>
          </div>
          <div class="col-md-3">
            <select v-model="filters.priority" class="form-select">
              <option value="">All Priorities</option>
              <option value="high">High</option>
              <option value="medium">Medium</option>
              <option value="low">Low</option>
            </select>
          </div>
          <div class="col-md-3">
            <input type="date" v-model="filters.date" class="form-control" />
          </div>
        </div>
      </div>
    </div>

    <!-- Table -->
    <div class="card shadow-sm border-0 border-top-0 rounded-bottom-4 overflow-hidden">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th scope="col" class="text-uppercase text-secondary small fw-semibold py-3 px-4">Task</th>
              <th scope="col" class="text-uppercase text-secondary small fw-semibold py-3 px-4">Status</th>
              <th scope="col" class="text-uppercase text-secondary small fw-semibold py-3 px-4">Priority</th>
              <th scope="col" class="text-uppercase text-secondary small fw-semibold py-3 px-4">Due Date</th>
              <th scope="col" class="text-uppercase text-secondary small fw-semibold py-3 px-4 text-end">Actions</th>
            </tr>
          </thead>
          <tbody class="border-top-0">
            <tr v-for="task in tasks" :key="task.id">
              <td class="px-4 py-3">
                <p class="fw-bold text-dark mb-0">{{ task.title }}</p>
                <p class="text-muted small mb-0 text-truncate" style="max-width: 250px;">{{ task.description }}</p>
              </td>
              <td class="px-4 py-3">
                <span class="badge rounded-pill" :class="statusClass(task.status)">
                  {{ task.status.replace('_', ' ') }}
                </span>
              </td>
              <td class="px-4 py-3">
                 <span class="d-flex align-items-center small fw-bold text-uppercase" :class="priorityClass(task.priority)">
                  <i class="bi bi-circle-fill me-2" style="font-size: 0.5rem;" :class="priorityDot(task.priority)"></i>
                  {{ task.priority }}
                 </span>
              </td>
              <td class="px-4 py-3 small text-muted">{{ task.due_date || 'N/A' }}</td>
              <td class="px-4 py-3 text-end">
                <button @click="handleDelete(task.id)" class="btn btn-outline-danger btn-sm rounded-circle">
                  <i class="bi bi-trash3"></i>
                </button>
              </td>
            </tr>
            <tr v-if="loading">
               <td colspan="5" class="text-center py-5 text-muted">
                 <div class="spinner-border spinner-border-sm me-2" role="status"></div> Loading tasks...
               </td>
            </tr>
            <tr v-else-if="tasks.length === 0">
               <td colspan="5" class="text-center py-5 text-muted">No tasks found.</td>
            </tr>
          </tbody>
        </table>
      </div>
      <!-- Sentinel for Scroll Detection -->
      <div v-if="hasMore && !loading" ref="scrollSentinel" style="height: 10px;"></div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted, watch } from 'vue';
import axios from 'axios';
import { Search, Trash2 } from 'lucide-vue-next';

const tasks = ref([]);
const loading = ref(false);
const page = ref(1);
const hasMore = ref(true);
const scrollSentinel = ref(null);
const filters = ref({
  search: '',
  status: '',
  priority: '',
  date: ''
});

const fetchTasks = async (reset = false) => {
  if (loading.value) return;
  if (reset) {
    page.value = 1;
    tasks.value = [];
    hasMore.value = true;
  }
  
  if (!hasMore.value) return;

  loading.value = true;
  try {
    const { data } = await axios.get('/api/tasks', { 
      params: { ...filters.value, page: page.value } 
    });
    
    if (reset) {
        tasks.value = data.data;
    } else {
        tasks.value = [...tasks.value, ...data.data];
    }
    
    hasMore.value = data.next_page_url !== null;
    if (hasMore.value) page.value++;
  } catch (err) {
    console.error(err);
  } finally {
    loading.value = false;
  }
};

let observer = null;

onMounted(() => {
  fetchTasks(true);

  // Setup Intersection Observer for infinite scroll
  observer = new IntersectionObserver((entries) => {
    if (entries[0].isIntersecting && !loading.value && hasMore.value) {
      fetchTasks();
    }
  }, { threshold: 1.0 });

  watch(scrollSentinel, (newVal) => {
    if (newVal) observer.observe(newVal);
  });
});

onUnmounted(() => {
  if (observer) observer.disconnect();
});

watch(filters, () => fetchTasks(true), { deep: true });

const handleDelete = async (id) => {
    if(!confirm('Are you sure?')) return;
    try {
        await axios.delete(`/api/tasks/${id}`);
        fetchTasks(true);
    } catch(err) {
        console.error(err);
    }
}

const statusClass = (status) => {
  switch (status) {
    case 'done': return 'bg-success text-white';
    case 'in_progress': return 'bg-primary text-white';
    default: return 'bg-warning text-dark';
  }
};

const priorityClass = (p) => {
  switch (p) {
    case 'high': return 'text-danger';
    case 'medium': return 'text-warning';
    default: return 'text-primary';
  }
};

const priorityDot = (p) => {
  switch (p) {
    case 'high': return 'text-danger';
    case 'medium': return 'text-warning';
    default: return 'text-primary';
  }
};
</script>
