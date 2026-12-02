@extends('layouts.app')

@section('title', 'UniCaronas — Consultas SQL')

@section('content')
    <header class="flex items-start justify-between gap-4">
        <div>
            <p class="uni-eyebrow">BANCO DE DADOS RELACIONAL · SQL PURO</p>
            <h1 class="mt-0.5 text-[26px] leading-tight font-bold tracking-[-0.02em] text-[#121d17]">
                Consultas do Sistema
            </h1>
            <p class="mt-1 text-[13.5px] text-[#6e7b74]">
                Resultados executados diretamente no banco via SQL (`INNER JOIN`, `LEFT JOIN`, `GROUP BY`, `COUNT`, `SUM`, `AVG` e `ORDER BY`).
            </p>
        </div>

        <a href="{{ route('home') }}"
           class="shrink-0 rounded-full border border-[#e4eae6] bg-white px-4 py-2 text-[12.5px] font-bold text-[#153f2e] shadow-2xs transition hover:bg-[#f2f6f3]">
            Início
        </a>
    </header>

    <div class="mt-6 space-y-5">
        @foreach($consultas as $consulta)
            <section class="uni-card overflow-hidden">
                <div class="border-b border-[#eef2ef] bg-[#f4f7f5] px-5 py-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h2 class="text-[15.5px] font-bold text-[#121d17]">
                            {{ $consulta['numero'] }} — {{ $consulta['titulo'] }}
                        </h2>
                        <span class="rounded-full bg-[#e3f1e5] px-3 py-1 text-[10.5px] font-bold tracking-wide text-[#1f5c42]">
                            {{ $consulta['conceitos'] }}
                        </span>
                    </div>
                    <p class="mt-1 text-[12.5px] text-[#5c6b63]">{{ $consulta['objetivo'] }}</p>
                </div>

                <div class="overflow-x-auto p-4">
                    @if(count($consulta['dados']) > 0)
                        @php($colunas = array_keys($consulta['dados'][0]))
                        <table class="w-full min-w-[540px] border-collapse text-left text-[12.5px]">
                            <thead>
                                <tr class="border-b border-[#e4eae6] text-[10.5px] font-bold tracking-wider uppercase text-[#6e7b74]">
                                    @foreach($colunas as $col)
                                        <th class="px-3 py-2">{{ $col }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#f0f4f1] text-[#1e2b24]">
                                @foreach($consulta['dados'] as $linha)
                                    <tr class="hover:bg-[#f8faf8]">
                                        @foreach($colunas as $col)
                                            <td class="px-3 py-2.5 whitespace-nowrap">
                                                {{ $linha[$col] ?? '—' }}
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <p class="mt-2.5 text-right text-[11px] font-semibold text-[#7a867f]">
                            {{ count($consulta['dados']) }} {{ count($consulta['dados']) === 1 ? 'registro retornado' : 'registros retornados' }}
                        </p>
                    @else
                        <p class="py-3 text-center text-[13px] text-[#7a867f]">Nenhum registro encontrado para esta consulta.</p>
                    @endif
                </div>
            </section>
        @endforeach
    </div>
@endsection

