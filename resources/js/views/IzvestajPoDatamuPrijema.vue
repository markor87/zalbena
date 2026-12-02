<template>
  <ReportTableView
    title="Евиденција жалби по датуму пријема"
    subtitle="Преглед свих жалби сортираних по датуму пријема"
    endpoint="/izvestaj-po-datumu-prijema"
    search-placeholder="Име, презиме, пријемни број, број решења..."
    :columns="columns"
    :sifarnik-fields="['institucija_podnosioca_zalbe', 'status_zalbe']"
    :date-fields="['datum_prijema_zalbe']"
  />
</template>

<script setup>
import ReportTableView from '@/components/ReportTableView.vue';

const columns = [
  { key: 'ime_i_prezime', label: 'Име и презиме', primary: true },
  { key: 'datum_prijema_zalbe', label: 'Датум пријема', type: 'date' },
  { key: 'institucija_podnosioca_zalbe', label: 'Институција' },
  { key: 'prijemni_broj', label: 'Пријемни број', tabular: true },
  { key: 'broj_resenja', label: 'Број решења', tabular: true },
  { key: 'status_zalbe', label: 'Статус', badge: true },
];
</script>
