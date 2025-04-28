<template>
  
  <div class="pdf-upload-container">
    <p class="subtitle">(votre CV est obligatoire)</p>
    
    <div class="divider"></div>
    
    <label class="file-selector">
      <input 
        type="file" 
        accept=".pdf" 
        @change="handleFileSelect"
        style="display: none;"
      >
      <span class="file-selector-text">Cliquez pour sélectionner des fichiers PDF</span>
    </label>
    
    <p class="file-requirements">Formats acceptés: PDF uniquement</p>
    
    <div v-if="selectedFile" class="selected-file">
      <i class="fas fa-file-pdf"></i>
      <span>{{ selectedFile.name }}</span>
      <button @click="removeFile" class="remove-btn">
        <i class="fas fa-times"></i>
      </button>
    </div>
    
    <iframe 
      v-if="pdfUrl" 
      :src="pdfUrl" 
      class="pdf-preview"
      frameborder="0"
    ></iframe>
  </div>
</template>

<script>
export default {
  name: 'PdfUpload',
  data() {
    return {
      selectedFile: null,
      pdfUrl: null
    }
  },
  methods: {
    handleFileSelect(event) {
      const file = event.target.files[0];
      if (file && file.type === 'application/pdf') {
        this.selectedFile = file;
        this.pdfUrl = URL.createObjectURL(file);
      } else {
        alert('Veuillez sélectionner un fichier PDF valide.');
      }
    },
    removeFile() {
      if (this.pdfUrl) {
        URL.revokeObjectURL(this.pdfUrl);
      }
      this.selectedFile = null;
      this.pdfUrl = null;
      // Reset file input
      event.target.parentNode.querySelector('input[type=file]').value = '';
    }
  },
  beforeUnmount() {
    if (this.pdfUrl) {
      URL.revokeObjectURL(this.pdfUrl);
    }
  }
}
</script>

<style scoped>
.pdf-upload-container {
  max-width: 600px;
  margin: 0 auto;
  padding: 20px;
  font-family: 'Arial', sans-serif;
  color: #333;
}

h3 {
  margin: 0;
  font-size: 18px;
  font-weight: 600;
}

.subtitle {
  margin: 5px 0 15px;
  font-size: 14px;
  color: #666;
}

.divider {
  height: 1px;
  background-color: #ddd;
  margin: 10px 0;
}

.file-selector {
  display: block;
  padding: 15px;
  border: 2px dashed #ccc;
  border-radius: 5px;
  text-align: center;
  cursor: pointer;
  transition: all 0.3s;
  margin-bottom: 10px;
}

.file-selector:hover {
  border-color: #999;
  background-color: #f9f9f9;
}

.file-selector-text {
  font-size: 16px;
  color: #555;
}

.file-requirements {
  font-size: 13px;
  color: #777;
  margin: 5px 0 15px;
  text-align: center;
}

.selected-file {
  display: flex;
  align-items: center;
  padding: 10px;
  background-color: #f5f5f5;
  border-radius: 5px;
  margin-bottom: 15px;
}

.selected-file i {
  color: #e74c3c;
  margin-right: 10px;
}

.selected-file span {
  flex-grow: 1;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.remove-btn {
  background: none;
  border: none;
  color: #777;
  cursor: pointer;
  padding: 5px;
}

.remove-btn:hover {
  color: #e74c3c;
}

.pdf-preview {
  width: 100%;
  height: 500px;
  border: 1px solid #eee;
  border-radius: 5px;
  margin-top: 10px;
}
</style>