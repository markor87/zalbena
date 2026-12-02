<template>
  <ReportTableView
    title="Датум експедиције решених жалби"
    subtitle="Преглед решених жалби са датумом експедиције"
    endpoint="/izvestaj-datum-ekspedicije"
    search-placeholder="Име, презиме, пријемни број, број решења..."
    :columns="columns"
    :sifarnik-fields="['institucija_podnosioca_zalbe']"
    :date-fields="['datum_ekspedicije_ds_organu']"
  />
</template>

<script setup>
import ReportTableView from '@/components/ReportTableView.vue';

const columns = [
  { key: 'ime_i_prezime', label: 'Име и презиме', primary: true },
  { key: 'institucija_podnosioca_zalbe', label: 'Институција' },
  { key: 'prijemni_broj', label: 'Пријемни број', tabular: true },
  { key: 'broj_resenja', label: 'Број решења', tabular: true },
  { key: 'datum_ekspedicije_ds_organu', label: 'Датум експедиције', type: 'date' },
];
</script>
