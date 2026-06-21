<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

defineProps({
    categories: {
        type: Array,
        required: true
    }
});

const editingCategory = ref(null);

const form = useForm({
    name: '',
});

const submit = () => {
    if (editingCategory.value) {
        form.put(route('categories.update', editingCategory.value), {
            onSuccess: () => cancelEdit(),
        });
    } else {
        form.post(route('categories.store'), {
            onSuccess: () => form.reset(),
        });
    }
};

const startEdit = (category) => {
    editingCategory.value = category.id;
    form.name = category.name;
    form.clearErrors();
};

const cancelEdit = () => {
    editingCategory.value = null;
    form.reset();
    form.clearErrors();
};

const deleteCategory = (id) => {
    if (confirm('¿Seguro que quieres eliminar esta categoría?')) {
        form.delete(route('categories.destroy', id));
    }
};
</script>

<template>
    <Head title="Categorías" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Gestión de Categorías
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-3 gap-6">
                
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 h-fit">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">
                        {{ editingCategory ? 'Editar Categoría' : 'Nueva Categoría' }}
                    </h3>
                    
                    <form @submit.prevent="submit" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nombre</label>
                            <input 
                                v-model="form.name" 
                                type="text" 
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                            />
                            <span v-if="form.errors.name" class="text-sm text-red-600 mt-1 block">
                                {{ form.errors.name }}
                            </span>
                        </div>

                        <div class="flex gap-2">
                            <button 
                                type="submit" 
                                :disabled="form.processing"
                                class="flex-1 flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 disabled:opacity-50"
                            >
                                {{ editingCategory ? 'Actualizar' : 'Guardar' }}
                            </button>
                            
                            <button 
                                v-if="editingCategory"
                                @click="cancelEdit"
                                type="button"
                                class="py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50"
                            >
                                Cancelar
                            </button>
                        </div>
                    </form>
                </div>

                <div class="md:col-span-2 bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Lista de Categorías</h3>
                    
                    <ul class="divide-y divide-gray-200">
                        <li v-for="category in categories" :key="category.id" class="py-3 flex justify-between items-center">
                            <div>
                                <span class="text-gray-700 font-medium block">{{ category.name }}</span>
                                <span class="text-xs font-mono text-gray-400">/categories/{{ category.slug }}</span>
                            </div>
                            
                            <div class="flex gap-2">
                                <button 
                                    @click="startEdit(category)"
                                    class="text-sm text-indigo-600 hover:text-indigo-900 bg-indigo-50 px-3 py-1 rounded"
                                >
                                    Editar
                                </button>
                                <button 
                                    @click="deleteCategory(category.id)"
                                    class="text-sm text-red-600 hover:text-red-900 bg-red-50 px-3 py-1 rounded"
                                >
                                    Borrar
                                </button>
                            </div>
                        </li>
                    </ul>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>