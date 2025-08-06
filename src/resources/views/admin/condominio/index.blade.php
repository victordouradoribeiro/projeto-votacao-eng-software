@extends('layouts.app')

@section('title', 'Gerenciar Condomínios')

@section('navbar')
    <x-admin_navbar current-page="condominios" />
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Gerenciar Condomínios</h2>
        <a href="#" class="btn btn-primary">Adicionar Condomínio</a>
    </div>

    <div class="mb-3">
        <div class="input-group">
            <span class="input-group-text"><i class="fas fa-search"></i></span>
            <input type="text" class="form-control" placeholder="Pesquisar condomínios">
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th scope="col">NOME</th>
                            <th scope="col">ENDEREÇO</th>
                            <th scope="col">SÍNDICO</th>
                            <th scope="col">AÇÕES</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Vila da Folha</td>
                            <td>Av. Secundária, 456</td>
                            <td>Maria Souza</td>
                            <td>
                                <button class="btn btn-outline-primary btn-sm me-2">Editar</button>
                                <button class="btn btn-outline-danger btn-sm">Remover</button>
                            </td>
                        </tr>
                        <tr>
                            <td>Vila da Cortina</td>
                            <td>Av. Beta Alámo, 177</td>
                            <td>Carlos Mariano</td>
                            <td>
                                <button class="btn btn-outline-primary btn-sm me-2">Editar</button>
                                <button class="btn btn-outline-danger btn-sm">Remover</button>
                            </td>
                        </tr>
                        <tr>
                            <td>Vila da Cerâmica</td>
                            <td>Av. Primária, 8951</td>
                            <td>Breno Silva</td>
                            <td>
                                <button class="btn btn-outline-primary btn-sm me-2">Editar</button>
                                <button class="btn btn-outline-danger btn-sm">Remover</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .btn-primary {
            background-color: #0d6efd; /* Exemplo de cor para o botão "Adicionar Condomínio" */
            border-color: #0d6efd;
            font-weight: 500;
            padding: 0.5rem 1.5rem;
            border-radius: 8px;
            transition: background-color 0.3s ease;
        }
        .btn-primary:hover {
            background-color: #0b5ed7;
            border-color: #0a58ca;
        }
        .input-group-text {
            background-color: #e9ecef;
            border-right: 0;
            border-radius: .25rem 0 0 .25rem;
        }
        .form-control {
            border-left: 0;
            border-radius: 0 .25rem .25rem 0;
        }
        .table thead th {
            background-color: #e9ecef; /* Cor de fundo para o cabeçalho da tabela */
            font-weight: 600;
        }
    </style>
@endpush