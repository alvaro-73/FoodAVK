@extends('layouts.admin')

@section('admin-content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Novo Produto</h2>
        <p class="text-gray-600 mt-1">Cadastre um produto no cardápio.</p>
    </div>

    <div class="bg-white rounded-xl shadow p-6 max-w-2xl">
        <form>
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Nome do produto</label>
                <input type="text" placeholder="Ex.: Hambúrguer Artesanal"
                    class="w-full border rounded-lg p-3">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Categoria</label>
                <select class="w-full border rounded-lg p-3">
                    <option>Selecione uma categoria</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Descrição</label>
                <textarea placeholder="Descreva o produto"
                    class="w-full border rounded-lg p-3"></textarea>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Preço</label>
                <input type="number" step="0.01" placeholder="0,00"
                    class="w-full border rounded-lg p-3">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Imagem do produto</label>
                <input type="file" accept="image/*"
                    class="w-full border rounded-lg p-3">
            </div>

            <div class="flex gap-3">
                <button type="button" class="bg-orange-600 text-white px-5 py-2 rounded-lg">
                    Salvar produto
                </button>

                <a href="{{ route('admin.produtos.index') }}"
                   class="border px-5 py-2 rounded-lg">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
@endsection