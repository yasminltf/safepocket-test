<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Documents - Admin</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
    <script src="https://unpkg.com/axios/dist/axios.min.js"></script>
</head>
<body class="bg-gray-100">
    <div id="app" class="min-h-screen">
        <header class="bg-white shadow-sm border-b">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center py-4">
                    <div class="flex items-center">
                        <h1 class="text-2xl font-bold text-gray-900">
                            <i class="fas fa-folder-open text-blue-600 mr-3"></i>
                            User KYC Documents
                        </h1>
                    </div>
                    <div class="flex items-center space-x-4">
                        <button @click="refreshDocuments" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors">
                            <i class="fas fa-sync-alt mr-2"></i>Refresh
                        </button>
                        <a href="/admin" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg transition-colors">
                            <i class="fas fa-arrow-left mr-2"></i>Back to Admin Panel
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="bg-white rounded-lg shadow-sm border p-4 mb-6">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center space-x-4">
                        <button @click="selectAllDownloaded" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition-colors">
                            <i class="fas fa-check-double mr-2"></i>Select All Downloaded
                        </button>
                        <button @click="selectAll" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors">
                            <i class="fas fa-check-square mr-2"></i>Select All
                        </button>
                        <button @click="deselectAll" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition-colors">
                            <i class="fas fa-square mr-2"></i>Deselect All
                        </button>
                        <button @click="confirmBulkDelete" :disabled="selectedPaths.length === 0" 
                                :class="selectedPaths.length === 0 ? 'bg-red-300 cursor-not-allowed' : 'bg-red-600 hover:bg-red-700'"
                                class="text-white px-4 py-2 rounded-lg transition-colors">
                            <i class="fas fa-trash mr-2"></i>Delete Selected (@{{ selectedPaths.length }})
                        </button>
                    </div>
                    <div class="flex items-center space-x-4">
                        <div class="relative">
                            <input v-model="searchQuery" type="text" placeholder="Search by name or email..." 
                                   class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent w-64">
                            <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        </div>
                        <select v-model="filterDownloaded" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="all">All Files</option>
                            <option value="downloaded">Downloaded Only</option>
                            <option value="not_downloaded">Not Downloaded</option>
                        </select>
                        <span class="text-sm text-gray-600">@{{ filteredDocuments.length }} files</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm border overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    <input type="checkbox" @change="toggleSelectAll" :checked="allVisibleSelected" 
                                           class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer" @click="sortBy('display_user_id')">
                                    User ID
                                    <i v-if="sortKey === 'display_user_id'" :class="sortOrder === 'asc' ? 'fas fa-sort-up' : 'fas fa-sort-down'" class="ml-1"></i>
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer" @click="sortBy('user_name')">
                                    User Name
                                    <i v-if="sortKey === 'user_name'" :class="sortOrder === 'asc' ? 'fas fa-sort-up' : 'fas fa-sort-down'" class="ml-1"></i>
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Email
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    File Type
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Size
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer" @click="sortBy('files_downloaded')">
                                    Downloaded
                                    <i v-if="sortKey === 'files_downloaded'" :class="sortOrder === 'asc' ? 'fas fa-sort-up' : 'fas fa-sort-down'" class="ml-1"></i>
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Status
                                </th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr v-for="doc in filteredDocuments" :key="doc.id" 
                                :class="{'bg-blue-50': isSelected(doc.file_path), 'bg-red-50': !doc.exists}"
                                class="hover:bg-gray-50">
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <input type="checkbox" :checked="isSelected(doc.file_path)" @change="toggleSelection(doc)"
                                           :disabled="!doc.exists"
                                           class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    @{{ doc.display_user_id }}
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">
                                    @{{ doc.user_name }}
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">
                                    @{{ doc.user_email }}
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <i :class="getFileIcon(doc.file_type_key)" class="mr-2 text-lg" :style="{ color: getFileColor(doc.file_type_key) }"></i>
                                        <span class="text-sm text-gray-900">@{{ doc.file_type }}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <span v-if="doc.exists">@{{ doc.size || '-' }}</span>
                                    <span v-else class="text-red-500">File Missing</span>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <span v-if="doc.files_downloaded" 
                                          class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        <i class="fas fa-check-circle mr-1"></i> Downloaded
                                    </span>
                                    <span v-else 
                                          class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                        <i class="fas fa-clock mr-1"></i> Not Downloaded
                                    </span>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <span :class="getStatusColor(doc.verification_status)" 
                                          class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium">
                                        @{{ doc.verification_status }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex items-center justify-end space-x-2">
                                        <button v-if="doc.exists" @click="previewFile(doc)" 
                                                class="text-blue-600 hover:text-blue-900" title="Preview">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button v-if="doc.exists" @click="confirmDeleteSingle(doc)" 
                                                class="text-red-600 hover:text-red-900" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                        <span v-if="!doc.exists" class="text-gray-400">
                                            <i class="fas fa-ban"></i>
                                        </span>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="filteredDocuments.length === 0">
                                <td colspan="9" class="px-4 py-8 text-center text-gray-500">
                                    <i class="fas fa-folder-open text-4xl mb-2 block"></i>
                                    No documents found
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-4 bg-white rounded-lg shadow-sm border p-4">
                <div class="flex justify-between items-center text-sm text-gray-600">
                    <div>
                        <span class="font-medium">Total:</span> @{{ documents.length }} files |
                        <span class="font-medium">Existing:</span> @{{ existingCount }} |
                        <span class="font-medium">Missing:</span> @{{ missingCount }} |
                        <span class="font-medium">Downloaded:</span> @{{ downloadedCount }}
                    </div>
                    <div>
                        <span class="font-medium">Selected:</span> @{{ selectedPaths.length }} files
                    </div>
                </div>
            </div>
        </main>

        <div v-if="showDeleteModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
            <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
                <div class="mt-3">
                    <div class="flex items-center justify-center w-12 h-12 mx-auto bg-red-100 rounded-full">
                        <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mt-4 text-center">Confirm Delete</h3>
                    <p class="text-sm text-gray-500 mt-2 text-center">
                        Are you sure you want to delete @{{ deleteCount }} file(s) from S3 storage? 
                        This action cannot be undone.
                    </p>
                    <div class="flex justify-center space-x-3 mt-6">
                        <button @click="showDeleteModal = false" 
                                class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400">
                            Cancel
                        </button>
                        <button @click="executeDelete" 
                                class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">
                            Delete
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div v-if="loading" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 flex items-center justify-center">
            <div class="bg-white rounded-lg p-6 flex flex-col items-center">
                <div class="animate-spin rounded-full h-16 w-16 border-b-2 border-blue-600"></div>
                <p class="mt-4 text-gray-600">@{{ loadingMessage }}</p>
            </div>
        </div>
    </div>

    <script>
        const { createApp } = Vue;

        axios.defaults.headers.common['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

        createApp({
            data() {
                return {
                    documents: [],
                    selectedPaths: [],
                    loading: false,
                    loadingMessage: 'Loading...',
                    searchQuery: '',
                    filterDownloaded: 'all',
                    sortKey: 'display_user_id',
                    sortOrder: 'asc',
                    showDeleteModal: false,
                    deleteCount: 0,
                    pendingDeletePaths: []
                }
            },
            computed: {
                filteredDocuments() {
                    let filtered = this.documents;
                    
                    if (this.searchQuery) {
                        const query = this.searchQuery.toLowerCase();
                        filtered = filtered.filter(doc => 
                            doc.user_name.toLowerCase().includes(query) ||
                            doc.user_email.toLowerCase().includes(query) ||
                            doc.display_user_id.toString().includes(query)
                        );
                    }
                    
                    if (this.filterDownloaded === 'downloaded') {
                        filtered = filtered.filter(doc => doc.files_downloaded);
                    } else if (this.filterDownloaded === 'not_downloaded') {
                        filtered = filtered.filter(doc => !doc.files_downloaded);
                    }
                    
                    filtered = [...filtered].sort((a, b) => {
                        let aVal = a[this.sortKey];
                        let bVal = b[this.sortKey];
                        
                        if (typeof aVal === 'string') {
                            aVal = aVal.toLowerCase();
                            bVal = bVal.toLowerCase();
                        }
                        
                        if (aVal < bVal) return this.sortOrder === 'asc' ? -1 : 1;
                        if (aVal > bVal) return this.sortOrder === 'asc' ? 1 : -1;
                        return 0;
                    });
                    
                    return filtered;
                },
                allVisibleSelected() {
                    const existingDocs = this.filteredDocuments.filter(d => d.exists);
                    if (existingDocs.length === 0) return false;
                    return existingDocs.every(d => this.selectedPaths.includes(d.file_path));
                },
                existingCount() {
                    return this.documents.filter(d => d.exists).length;
                },
                missingCount() {
                    return this.documents.filter(d => !d.exists).length;
                },
                downloadedCount() {
                    return this.documents.filter(d => d.files_downloaded && d.exists).length;
                }
            },
            mounted() {
                this.loadDocuments();
            },
            methods: {
                async loadDocuments() {
                    this.loading = true;
                    this.loadingMessage = 'Loading documents...';
                    try {
                        const response = await axios.get('{{ route("admin.user-documents.list") }}');
                        if (response.data.success) {
                            this.documents = response.data.data;
                        }
                    } catch (error) {
                        console.error('Failed to load documents:', error);
                        alert('Failed to load documents');
                    } finally {
                        this.loading = false;
                    }
                },
                
                refreshDocuments() {
                    this.selectedPaths = [];
                    this.loadDocuments();
                },
                
                isSelected(path) {
                    return this.selectedPaths.includes(path);
                },
                
                toggleSelection(doc) {
                    if (!doc.exists) return;
                    
                    const index = this.selectedPaths.indexOf(doc.file_path);
                    if (index > -1) {
                        this.selectedPaths.splice(index, 1);
                    } else {
                        this.selectedPaths.push(doc.file_path);
                    }
                },
                
                toggleSelectAll() {
                    const existingDocs = this.filteredDocuments.filter(d => d.exists);
                    if (this.allVisibleSelected) {
                        existingDocs.forEach(d => {
                            const index = this.selectedPaths.indexOf(d.file_path);
                            if (index > -1) {
                                this.selectedPaths.splice(index, 1);
                            }
                        });
                    } else {
                        existingDocs.forEach(d => {
                            if (!this.selectedPaths.includes(d.file_path)) {
                                this.selectedPaths.push(d.file_path);
                            }
                        });
                    }
                },
                
                selectAll() {
                    this.selectedPaths = this.documents.filter(d => d.exists).map(d => d.file_path);
                },
                
                selectAllDownloaded() {
                    this.selectedPaths = this.documents
                        .filter(d => d.exists && d.files_downloaded)
                        .map(d => d.file_path);
                },
                
                deselectAll() {
                    this.selectedPaths = [];
                },
                
                sortBy(key) {
                    if (this.sortKey === key) {
                        this.sortOrder = this.sortOrder === 'asc' ? 'desc' : 'asc';
                    } else {
                        this.sortKey = key;
                        this.sortOrder = 'asc';
                    }
                },
                
                confirmBulkDelete() {
                    if (this.selectedPaths.length === 0) return;
                    this.pendingDeletePaths = [...this.selectedPaths];
                    this.deleteCount = this.selectedPaths.length;
                    this.showDeleteModal = true;
                },
                
                confirmDeleteSingle(doc) {
                    this.pendingDeletePaths = [doc.file_path];
                    this.deleteCount = 1;
                    this.showDeleteModal = true;
                },
                
                async executeDelete() {
                    this.showDeleteModal = false;
                    this.loading = true;
                    this.loadingMessage = 'Deleting files...';
                    
                    try {
                        const response = await axios.delete('{{ route("admin.user-documents.bulk-delete") }}', {
                            data: { paths: this.pendingDeletePaths }
                        });
                        
                        if (response.data.success) {
                            alert(response.data.message);
                            this.selectedPaths = this.selectedPaths.filter(p => !response.data.deleted.includes(p));
                            this.loadDocuments();
                        } else {
                            alert('Delete failed: ' + response.data.message);
                        }
                    } catch (error) {
                        console.error('Delete error:', error);
                        alert('Failed to delete files: ' + (error.response?.data?.message || error.message));
                    } finally {
                        this.loading = false;
                        this.pendingDeletePaths = [];
                    }
                },
                
                previewFile(doc) {
                    if (doc.preview_url) {
                        window.open(doc.preview_url, '_blank');
                    }
                },
                
                getFileIcon(fileType) {
                    switch (fileType) {
                        case 'id_front':
                        case 'id_back':
                            return 'fas fa-id-card';
                        case 'selfie':
                            return 'fas fa-portrait';
                        case 'selfie_video':
                            return 'fas fa-video';
                        default:
                            if (fileType.startsWith('address_image')) {
                                return 'fas fa-home';
                            }
                            return 'fas fa-file';
                    }
                },
                
                getFileColor(fileType) {
                    switch (fileType) {
                        case 'id_front':
                        case 'id_back':
                            return '#3B82F6';
                        case 'selfie':
                            return '#10B981';
                        case 'selfie_video':
                            return '#F59E0B';
                        default:
                            if (fileType.startsWith('address_image')) {
                                return '#8B5CF6';
                            }
                            return '#6B7280';
                    }
                },
                
                getStatusColor(status) {
                    switch (status) {
                        case 'approved':
                            return 'bg-green-100 text-green-800';
                        case 'rejected':
                            return 'bg-red-100 text-red-800';
                        case 'pending':
                        default:
                            return 'bg-yellow-100 text-yellow-800';
                    }
                }
            }
        }).mount('#app');
    </script>
</body>
</html>

