<template>
  <div>
    <!-- Upload Section -->
    <div 
        class="card border-2 border-dashed border-primary bg-light text-center mb-5"
        style="cursor: pointer; transition: 0.3s;"
        @dragover.prevent @drop.prevent="handleDrop"
        @click="$refs.fileInput.click()"
    >
      <div class="card-body p-5">
        <i class="bi bi-cloud-arrow-up display-4 text-primary mb-3"></i>
        <h3 class="h5 fw-bold text-dark">Upload Task CSV</h3>
        <p class="text-muted mb-4">Drag and drop your file here, or click to browse</p>
        
        <input 
          type="file" 
          ref="fileInput" 
          @change="handleFileSelect" 
          class="d-none" 
          accept=".csv"
        />
        
        <button 
          class="btn btn-primary px-4 fw-medium"
        >
          Select File
        </button>
      </div>
    </div>

    <!-- Active/Recent Imports -->
    <div v-if="imports.length > 0">
      <h3 class="h6 fw-bold text-muted text-uppercase mb-3">Active & Recent Imports</h3>
      
      <div v-for="imp in imports" :key="imp.id" class="card shadow-sm border-0 mb-3">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <p class="fw-bold text-dark mb-0">
                    Import #{{ imp.id }}
                    <span class="badge bg-light text-dark ms-2 fw-normal">User ID: {{ imp.user_id }}</span>
                </p>
                <span class="badge" :class="{'bg-warning': imp.status === 'processing', 'bg-success': imp.status === 'completed', 'bg-danger': imp.status === 'failed', 'bg-secondary': imp.status === 'pending'}">
                  {{ imp.status }}
                </span>
            </div>
            <p class="small fw-bold text-muted mb-0">
              {{ imp.processed_rows + imp.failed_rows }} / {{ imp.total_rows }}
            </p>
          </div>

          <!-- Progress Bar -->
          <div class="progress mb-2" style="height: 8px;">
            <div 
              class="progress-bar progress-bar-striped progress-bar-animated bg-primary"
              role="progressbar" 
              :style="{ width: calculateProgress(imp) + '%' }" 
              :aria-valuenow="calculateProgress(imp)" 
              aria-valuemin="0" 
              aria-valuemax="100">
            </div>
          </div>

          <div class="d-flex justify-content-between small">
            <span class="text-success fw-medium"><i class="bi bi-check-circle me-1"></i>Processed: {{ imp.processed_rows }}</span>
            <span class="text-danger fw-medium"><i class="bi bi-x-circle me-1"></i>Failed: {{ imp.failed_rows }}</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import axios from 'axios';
import { UploadCloud } from 'lucide-vue-next';
import Echo from 'laravel-echo';
import { useAuthStore } from '../stores/auth';

const auth = useAuthStore();
const imports = ref([]);
const fileInput = ref(null);

const fetchImports = async () => {
    try {
        const { data } = await axios.get('/api/imports');
        imports.value = data.data;
    } catch (err) {
        console.error(err);
    }
}

onMounted(() => {
    fetchImports();

    // Setup Echo for real-time updates
    if (window.Echo) {
        window.Echo.private(`imports.${auth.user.id}`)
            .listen('TaskImportProgress', (e) => {
                // Double check that the update belongs to our current user
                if (e.import.user_id !== auth.user.id) return;

                const index = imports.value.findIndex(i => i.id === e.import.id);
                if (index !== -1) {
                    imports.value[index] = e.import;
                } else {
                    imports.value.unshift(e.import);
                }
            });
    }
});

onUnmounted(() => {
    if (window.Echo) {
        window.Echo.leave(`imports.${auth.user.id}`);
    }
});

const calculateProgress = (imp) => {
  if (imp.total_rows === 0) return 0;
  return Math.round(((imp.processed_rows + imp.failed_rows) / imp.total_rows) * 100);
};

const handleFileSelect = (e) => {
    const file = e.target.files[0];
    if (file) uploadFile(file);
}

const handleDrop = (e) => {
    const file = e.dataTransfer.files[0];
    if (file) uploadFile(file);
}

const uploadFile = async (file) => {
    const formData = new FormData();
    formData.append('file', file);
    try {
        const { data } = await axios.post('/api/imports', formData);
        imports.value.unshift(data);
    } catch (err) {
        alert('Upload failed: ' + (err.response?.data?.message || 'Unknown error'));
    }
}
</script>
