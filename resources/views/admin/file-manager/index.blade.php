<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>File Manager - Admin</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
    <script src="https://unpkg.com/axios/dist/axios.min.js"></script>
</head>
<body class="bg-gray-100">
    <div id="app" class="min-h-screen">
        <!-- Header -->
        <header class="bg-white shadow-sm border-b">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center py-4">
                    <div class="flex items-center">
                        <h1 class="text-2xl font-bold text-gray-900">
                            <i class="fas fa-folder-open text-blue-600 mr-3"></i>
                            S3 File Manager
                        </h1>
                    </div>
                    <div class="flex items-center space-x-4">
                        <button @click="refreshContents" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors">
                            <i class="fas fa-sync-alt mr-2"></i>Refresh
                        </button>
                        <button @click="showStats" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition-colors">
                            <i class="fas fa-chart-bar mr-2"></i>Stats
                        </button>
                        <a href="/admin" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg transition-colors">
                            <i class="fas fa-arrow-left mr-2"></i>Back to Admin Panel
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <!-- Breadcrumbs -->
            <nav class="flex mb-6" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <button @click="navigateTo('')" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600">
                            <i class="fas fa-home mr-2"></i>
                            Root
                        </button>
                    </li>
                    <li v-for="crumb in breadcrumbs" :key="crumb.path">
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                            <button @click="navigateTo(crumb.path)" class="text-sm font-medium text-gray-700 hover:text-blue-600">
                                @{{ crumb.name }}
                            </button>
                        </div>
                    </li>
                </ol>
            </nav>

            <!-- Toolbar -->
            <div class="bg-white rounded-lg shadow-sm border p-4 mb-6">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center space-x-4">
                        <button @click="showCreateDirectoryModal" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors">
                            <i class="fas fa-folder-plus mr-2"></i>New Folder
                        </button>
                        <button @click="showUploadModal" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition-colors">
                            <i class="fas fa-upload mr-2"></i>Upload File
                        </button>
                    </div>
                    <div class="flex items-center space-x-4">
                        <div class="relative">
                            <input v-model="searchQuery" type="text" placeholder="Search files..." 
                                   class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        </div>
                        <span class="text-sm text-gray-600">@{{ filteredContents.length }} items</span>
                    </div>
                </div>
            </div>

            <!-- File List -->
            <div class="bg-white rounded-lg shadow-sm border overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Name
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Size
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Modified
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Type
                                </th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr v-for="item in filteredContents" :key="item.path" class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <i :class="getFileIcon(item)" class="mr-3 text-lg" :style="{ color: getFileColor(item) }"></i>
                                        <div>
                                            <button v-if="item.type === 'directory'" @click="navigateTo(item.path)" 
                                                    class="text-sm font-medium text-blue-600 hover:text-blue-800">
                                                @{{ item.name }}
                                            </button>
                                            <span v-else class="text-sm font-medium text-gray-900">@{{ item.name }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    @{{ item.size || '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    @{{ item.last_modified || '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    @{{ item.mime_type || '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex items-center justify-end space-x-2">
                                        <button v-if="item.type === 'file'" @click="previewFile(item)" 
                                                class="text-blue-600 hover:text-blue-900">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button v-if="item.type === 'file'" @click="downloadFile(item)" 
                                                class="text-green-600 hover:text-green-900">
                                            <i class="fas fa-download"></i>
                                        </button>
                                        <button @click="showRenameModal(item)" 
                                                class="text-yellow-600 hover:text-yellow-900">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button @click="confirmDelete(item)" 
                                                class="text-red-600 hover:text-red-900">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>

        <!-- Create Directory Modal -->
        <div v-if="showCreateDirectory" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
            <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
                <div class="mt-3">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Create New Folder</h3>
                    <input v-model="newDirectoryName" type="text" placeholder="Folder name" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <div class="flex justify-end space-x-3 mt-4">
                        <button @click="showCreateDirectory = false" 
                                class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400">
                            Cancel
                        </button>
                        <button @click="createDirectory" 
                                class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                            Create
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Upload Modal -->
        <div v-if="showUpload" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
            <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
                <div class="mt-3">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Upload File</h3>
                    <input type="file" ref="fileInput" @change="handleFileSelect" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <div class="flex justify-end space-x-3 mt-4">
                        <button @click="showUpload = false" 
                                class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400">
                            Cancel
                        </button>
                        <button @click="uploadFile" 
                                class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                            Upload
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Rename Modal -->
        <div v-if="showRename" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
            <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
                <div class="mt-3">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Rename</h3>
                    <input v-model="newName" type="text" placeholder="New name" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <div class="flex justify-end space-x-3 mt-4">
                        <button @click="showRename = false" 
                                class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400">
                            Cancel
                        </button>
                        <button @click="renameItem" 
                                class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                            Rename
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Modal -->
        <div v-if="showStatsModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
            <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
                <div class="mt-3">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Storage Statistics</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Total Files:</span>
                            <span class="font-medium">@{{ stats.total_files }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Total Folders:</span>
                            <span class="font-medium">@{{ stats.total_directories }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Total Size:</span>
                            <span class="font-medium">@{{ stats.total_size }}</span>
                        </div>
                    </div>
                    <div class="flex justify-end mt-4">
                        <button @click="showStatsModal = false" 
                                class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400">
                            Close
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Loading Overlay -->
        <div v-if="loading" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 flex items-center justify-center">
            <div class="animate-spin rounded-full h-32 w-32 border-b-2 border-blue-600"></div>
        </div>
    </div>

    <script>
        const { createApp } = Vue;

        // Set up axios defaults for CSRF protection
        axios.defaults.headers.common['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

        createApp({
            data() {
                return {
                    currentPath: '',
                    contents: [],
                    breadcrumbs: [],
                    loading: false,
                    searchQuery: '',
                    showCreateDirectory: false,
                    showUpload: false,
                    showRename: false,
                    showStatsModal: false,
                    newDirectoryName: '',
                    newName: '',
                    selectedFile: null,
                    itemToRename: null,
                    stats: {
                        total_files: 0,
                        total_directories: 0,
                        total_size: '0 B'
                    }
                }
            },
            computed: {
                filteredContents() {
                    if (!this.searchQuery) return this.contents;
                    const query = this.searchQuery.toLowerCase();
                    return this.contents.filter(item => 
                        item.name.toLowerCase().includes(query)
                    );
                }
            },
            mounted() {
                this.loadContents();
                this.loadStats();
            },
            methods: {
                async loadContents() {
                    this.loading = true;
                    try {
                        const response = await axios.get('{{ route("admin.file-manager.contents") }}', {
                            params: { path: this.currentPath }
                        });
                        
                        if (response.data.success) {
                            this.contents = response.data.data.contents;
                            this.breadcrumbs = response.data.data.breadcrumbs;
                        }
                    } catch (error) {
                        console.error('Failed to load contents:', error);
                        alert('Failed to load directory contents');
                    } finally {
                        this.loading = false;
                    }
                },
                
                async loadStats() {
                    try {
                        const response = await axios.get('{{ route("admin.file-manager.stats") }}');
                        if (response.data.success) {
                            this.stats = response.data.data;
                        }
                    } catch (error) {
                        console.error('Failed to load stats:', error);
                    }
                },
                
                navigateTo(path) {
                    this.currentPath = path;
                    this.loadContents();
                },
                
                refreshContents() {
                    this.loadContents();
                    this.loadStats();
                },
                
                showCreateDirectoryModal() {
                    this.showCreateDirectory = true;
                    this.newDirectoryName = '';
                },
                
                async createDirectory() {
                    if (!this.newDirectoryName.trim()) return;
                    
                    try {
                        const response = await axios.post('{{ route("admin.file-manager.create-directory") }}', {
                            path: this.currentPath,
                            name: this.newDirectoryName.trim()
                        });
                        
                        if (response.data.success) {
                            this.showCreateDirectory = false;
                            this.loadContents();
                            this.loadStats();
                            alert('Directory created successfully');
                        }
                    } catch (error) {
                        console.error('Failed to create directory:', error);
                        alert(error.response?.data?.message || 'Failed to create directory');
                    }
                },
                
                showUploadModal() {
                    this.showUpload = true;
                    this.selectedFile = null;
                },
                
                handleFileSelect(event) {
                    this.selectedFile = event.target.files[0];
                },
                
                async uploadFile() {
                    if (!this.selectedFile) return;
                    
                    const formData = new FormData();
                    formData.append('file', this.selectedFile);
                    formData.append('path', this.currentPath);
                    
                    try {
                        const response = await axios.post('{{ route("admin.file-manager.upload") }}', formData, {
                            headers: {
                                'Content-Type': 'multipart/form-data'
                            }
                        });
                        
                        if (response.data.success) {
                            this.showUpload = false;
                            this.loadContents();
                            this.loadStats();
                            alert('File uploaded successfully');
                        }
                    } catch (error) {
                        console.error('Failed to upload file:', error);
                        alert(error.response?.data?.message || 'Failed to upload file');
                    }
                },
                
                showRenameModal(item) {
                    this.itemToRename = item;
                    this.newName = item.name;
                    this.showRename = true;
                },
                
                async renameItem() {
                    if (!this.newName.trim()) return;
                    
                    try {
                        const response = await axios.put('{{ route("admin.file-manager.rename") }}', {
                            old_path: this.itemToRename.path,
                            new_name: this.newName.trim()
                        });
                        
                        if (response.data.success) {
                            this.showRename = false;
                            this.loadContents();
                            alert('Renamed successfully');
                        }
                    } catch (error) {
                        console.error('Failed to rename:', error);
                        alert(error.response?.data?.message || 'Failed to rename');
                    }
                },
                
                async confirmDelete(item) {
                    if (!confirm(`Are you sure you want to delete "${item.name}"?`)) return;
                    
                    try {
                        const response = await axios.delete('{{ route("admin.file-manager.delete") }}', {
                            data: {
                                path: item.path,
                                type: item.type
                            }
                        });
                        
                        if (response.data.success) {
                            this.loadContents();
                            this.loadStats();
                            alert(`${item.type === 'directory' ? 'Directory' : 'File'} deleted successfully`);
                        }
                    } catch (error) {
                        console.error('Failed to delete:', error);
                        alert(error.response?.data?.message || 'Failed to delete');
                    }
                },
                
                downloadFile(item) {
                    const url = `{{ route("admin.file-manager.download") }}?path=${encodeURIComponent(item.path)}`;
                    window.open(url, '_blank');
                },
                
                previewFile(item) {
                    const url = `{{ route("admin.file-manager.preview") }}?path=${encodeURIComponent(item.path)}`;
                    window.open(url, '_blank');
                },
                
                showStats() {
                    this.showStatsModal = true;
                },
                
                getFileIcon(item) {
                    if (item.type === 'directory') {
                        return 'fas fa-folder';
                    }
                    
                    const ext = item.name.split('.').pop()?.toLowerCase();
                    switch (ext) {
                        case 'jpg':
                        case 'jpeg':
                        case 'png':
                        case 'gif':
                        case 'webp':
                        case 'svg':
                            return 'fas fa-image';
                        case 'mp4':
                        case 'mov':
                        case 'avi':
                        case 'webm':
                            return 'fas fa-video';
                        case 'pdf':
                            return 'fas fa-file-pdf';
                        case 'doc':
                        case 'docx':
                            return 'fas fa-file-word';
                        case 'xls':
                        case 'xlsx':
                            return 'fas fa-file-excel';
                        case 'zip':
                        case 'rar':
                            return 'fas fa-file-archive';
                        case 'txt':
                            return 'fas fa-file-alt';
                        default:
                            return 'fas fa-file';
                    }
                },
                
                getFileColor(item) {
                    if (item.type === 'directory') {
                        return '#3B82F6'; // Blue
                    }
                    
                    const ext = item.name.split('.').pop()?.toLowerCase();
                    switch (ext) {
                        case 'jpg':
                        case 'jpeg':
                        case 'png':
                        case 'gif':
                        case 'webp':
                        case 'svg':
                            return '#10B981'; // Green
                        case 'mp4':
                        case 'mov':
                        case 'avi':
                        case 'webm':
                            return '#F59E0B'; // Yellow
                        case 'pdf':
                            return '#EF4444'; // Red
                        case 'doc':
                        case 'docx':
                            return '#3B82F6'; // Blue
                        case 'xls':
                        case 'xlsx':
                            return '#10B981'; // Green
                        case 'zip':
                        case 'rar':
                            return '#8B5CF6'; // Purple
                        case 'txt':
                            return '#6B7280'; // Gray
                        default:
                            return '#6B7280'; // Gray
                    }
                }
            }
        }).mount('#app');
    </script>
</body>
</html>
