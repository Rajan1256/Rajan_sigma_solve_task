<template>
  <div class="min-vh-100 bg-light">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm mb-4">
      <div class="container-fluid px-4">
        <span class="navbar-brand fw-bold mb-0 h1">TaskForge</span>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item">
              <button 
                @click="activeView = 'tasks'"
                class="nav-link btn btn-link"
                :class="{ 'active fw-bold': activeView === 'tasks' }"
              >
                <i class="bi bi-list-task me-1"></i> Tasks
              </button>
            </li>
            <li class="nav-item">
              <button 
                @click="activeView = 'imports'"
                class="nav-link btn btn-link"
                :class="{ 'active fw-bold': activeView === 'imports' }"
              >
                <i class="bi bi-cloud-upload me-1"></i> Bulk Import
              </button>
            </li>
          </ul>
          
          <div class="d-flex align-items-center">
            <span class="text-white-50 small me-3">{{ auth.user?.email }}</span>
            <button @click="handleLogout" class="btn btn-outline-light btn-sm">
              <i class="bi bi-box-arrow-right me-1"></i> Logout
            </button>
          </div>
        </div>
      </div>
    </nav>

    <!-- Main Content -->
    <div class="container-fluid px-4">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="h4 text-dark fw-semibold mb-0">
          {{ activeView === 'tasks' ? 'Task Management' : 'Bulk Imports' }}
        </h2>
        <!-- Intentionally left empty for child component actions if needed -->
      </div>

      <!-- Content Area -->
      <div class="bg-white rounded-3 shadow-sm border p-4 mb-5">
        <div v-if="activeView === 'tasks'">
            <TaskList />
        </div>
        <div v-else>
            <ImportPanel />
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '../stores/auth';
import { LayoutList, UploadCloud, LogOut } from 'lucide-vue-next';
import TaskList from '../components/TaskList.vue';
import ImportPanel from '../components/ImportPanel.vue';

const auth = useAuthStore();
const router = useRouter();
const activeView = ref('tasks');
const showCreateModal = ref(false);

const userInitials = computed(() => {
  return auth.user?.email?.[0].toUpperCase() || 'U';
});

const handleLogout = () => {
  auth.logout();
  router.push({ name: 'login' });
};
</script>
