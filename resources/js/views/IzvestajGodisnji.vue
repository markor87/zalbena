<template>
  <ReportTableView
    title="Годишњи извештај"
    subtitle="Преглед жалби по институцији, основу и типу решења"
    endpoint="/izvestaj-godisnji"
    search-placeholder="Институција, основ, тип решења, статус..."
    :columns="columns"
    :sifarnik-fields="['institucija_podnosioca_zalbe', 'osnov_zalbe', 'tip_resenja', 'status_zalbe']"
    :date-fields="['datum_prijema_zalbe', 'datum_resavanja_na_zk']"
  />
</template>

<script setup>
import ReportTableView from '@/components/ReportTableView.vue';

const columns = [
  { key: 'institucija_podnosioca_zalbe', label: 'Институција', primary: true, wrap: true },
  { key: 'prijemni_broj', label: 'Пријемни број', tabular: true },
  { key: 'osnov_zalbe', label: 'Основ жалбе', wrap: true },
  { key: 'tip_resenja', label: 'Тип решења', wrap: true },
  { key: 'datum_prijema_zalbe', label: 'Датум пријема жалбе', type: 'date' },
  { key: 'datum_resavanja_na_zk', label: 'Датум решавања на ЖК', type: 'date' },
  { key: 'status_zalbe', label: 'Статус жалбе', badge: true },
];
</script>
