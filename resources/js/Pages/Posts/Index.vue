<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

defineProps({
    posts: { type: Array, required: true },
    categories: { type: Array, required: true }
});

const activeImage = ref(null);
// Almacena el ID del post que estamos editando (null si estamos creando)
const editingPost = ref(null);

const form = useForm({
    category_id: '',
    title: '',
    content: '',
    image: null
});

const submit = () => {
    if (editingPost.value !== null && editingPost.value !== undefined && editingPost.value !== '') {
        // ACTUALIZAR: Aplicamos la transformación PUT
        form.transform((data) => ({
            ...data,
            _method: 'put',
        })).post(route('posts.update', editingPost.value), {
            forceFormData: true,
            onSuccess: () => cancelEdit()
        });
    } else {
        // CREAR: 🌟 IMPORTANTE, limpiamos cualquier transformación previa pasándole los datos limpios
        form.transform((data) => ({
            ...data // Quitamos el _method de forma explícita
        })).post(route('posts.store'), {
            onSuccess: () => {
                form.reset();
                editingPost.value = null;
            }
        });
    }
};

// Cancela o limpia el modo edición de forma estricta
const cancelEdit = () => {
    editingPost.value = null; // 1. Apagamos el switch primero
    form.reset();             // 2. Limpiamos los inputs del formulario
    form.clearErrors();       // 3. Quitamos alertas rojas de validación
};

// Carga los datos del post en el formulario para empezar a editar
const startEdit = (post) => {
    editingPost.value = post.id;
    form.category_id = post.category_id;
    form.title = post.title;
    form.content = post.content;
    form.image = null; // Dejamos el archivo limpio por si quiere subir una foto nueva
    form.clearErrors();
};

const deletePost = (id) => {
    if (confirm('¿Seguro que quieres eliminar este artículo permanentemente?')) {
        form.delete(route('posts.destroy', id));
    }
};
</script>

<template>

    <Head title="Artículos" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Muro de Artículos</h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-3 gap-8">

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 h-fit sticky top-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">
                        {{ editingPost ? 'Editar Artículo' : 'Redactar Artículo' }}
                    </h3>

                    <form @submit.prevent="submit" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Categoría</label>
                            <select v-model="form.category_id"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                <option value="" disabled>Selecciona una categoría</option>
                                <option v-for="category in categories" :key="category.id" :value="category.id">{{
                                    category.name
                                    }}</option>
                            </select>
                            <span v-if="form.errors.category_id" class="text-sm text-red-600 mt-1 block">{{
                                form.errors.category_id }}</span>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Título</label>
                            <input v-model="form.title" type="text"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" />
                            <span v-if="form.errors.title" class="text-sm text-red-600 mt-1 block">{{ form.errors.title
                                }}</span>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Contenido</label>
                            <textarea v-model="form.content" rows="6"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"></textarea>
                            <span v-if="form.errors.content" class="text-sm text-red-600 mt-1 block">{{
                                form.errors.content
                                }}</span>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">
                                {{ editingPost ? 'Cambiar Imagen (Opcional)' : 'Imagen de Portada' }}
                            </label>
                            <input type="file" @input="form.image = $event.target.files[0]"
                                class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100"
                                accept="image/*" />
                            <span v-if="form.errors.image" class="text-sm text-red-600 mt-1 block">{{ form.errors.image
                                }}</span>
                        </div>

                        <div class="flex gap-2">
                            <button type="submit" :disabled="form.processing"
                                class="flex-1 flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 disabled:opacity-50 font-semibold">
                                {{ editingPost ? 'Actualizar' : 'Publicar' }}
                            </button>
                            <button v-if="editingPost" @click="cancelEdit" type="button"
                                class="py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                                Cancelar
                            </button>
                        </div>
                    </form>
                </div>

                <div class="lg:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-6 h-fit">
                    <div v-for="post in posts" :key="post.id"
                        class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 flex flex-col justify-between border border-gray-100">
                        <div>
                            <div class="flex justify-between items-start mb-2">
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                                    {{ post.category.name }}
                                </span>
                                <div class="flex gap-2">
                                    <button @click="startEdit(post)"
                                        class="text-xs text-indigo-600 hover:underline font-medium">Editar</button>
                                    <button @click="deletePost(post.id)"
                                        class="text-xs text-red-600 hover:underline font-medium">Borrar</button>
                                </div>
                            </div>

                            <h3 class="text-lg font-bold text-gray-900 mb-2 leading-snug">{{ post.title }}</h3>
                            <p class="text-gray-600 text-sm line-clamp-3 mb-4 whitespace-pre-line">{{ post.content }}
                            </p>
                        </div>

                        <div v-if="post.image_path"
                            class="w-full h-48 overflow-hidden rounded-md mb-4 bg-gray-100 border border-gray-100 group relative">
                            <img :src="'/storage/' + post.image_path"
                                class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105 cursor-pointer"
                                @click="activeImage = '/storage/' + post.image_path" />
                            <div
                                class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-10 transition flex items-center justify-center pointer-events-none">
                                <span
                                    class="text-white opacity-0 group-hover:opacity-100 text-2xl drop-shadow-md">🔍</span>
                            </div>
                        </div>

                        <div
                            class="border-t border-gray-100 pt-4 flex justify-between items-center text-xs text-gray-500">
                            <span>Por: <strong class="text-gray-700">{{ post.user.name }}</strong></span>
                            <span>{{ new Date(post.created_at).toLocaleDateString() }}</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <div v-if="activeImage"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black bg-opacity-75 backdrop-blur-sm"
            @click.self="activeImage = null">
            <div class="relative max-w-4xl max-h-[90vh] bg-white rounded-lg p-2 shadow-2xl flex flex-col">
                <button @click="activeImage = null"
                    class="absolute top-4 right-4 bg-black bg-opacity-50 text-white rounded-full p-2 hover:bg-opacity-70">✕</button>
                <img :src="activeImage" class="max-w-full max-h-[80vh] object-contain rounded" />
            </div>
        </div>

    </AuthenticatedLayout>
</template>