<template>
  <ReportTableView
    title="Одлуке суда"
    subtitle="Преглед одлука суда"
    endpoint="/izvestaj-odluke-suda"
    search-placeholder="Име, презиме, пријемни број, статус..."
    :columns="columns"
    :sifarnik-fields="['institucija_podnosioca_zalbe', 'status_zalbe', 'tip_presude']"
    :date-fields="['datum_prijema_odluke_us', 'datum_prijema_zalbe', 'datum_prijema_tuzbe_od_us']"
  />
</template>

<script setup>
import ReportTableView from '@/components/ReportTableView.vue';

const columns = [
  { key: 'ime_i_prezime', label: 'Име и презиме', primary: true },
  { key: 'institucija_podnosioca_zalbe', label: 'Институција' },
  { key: 'prijemni_broj', label: 'Пријемни број', tabular: true },
  { key: 'datum_prijema_odluke_us', label: 'Датум пријема одлуке УС', type: 'date' },
  { key: 'datum_prijema_zalbe', label: 'Датум пријема жалбе', type: 'date' },
  { key: 'datum_prijema_tuzbe_od_us', label: 'Датум пријема тужбе од УС', type: 'date' },
  { key: 'status_zalbe', label: 'Статус', badge: true },
  { key: 'tip_presude', label: 'Тип пресуде' },
];
</script>
