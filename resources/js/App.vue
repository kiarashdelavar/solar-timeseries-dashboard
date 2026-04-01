<template>
  <div style="max-width: 800px; margin: 40px auto; padding: 20px; font-family: sans-serif;">
    <h1 style="color: #333;">☀️ Solar Timeseries Dashboard</h1>
    <p style="color: #666; margin-bottom: 30px;">Live energy production monitoring</p>
    
    <div style="margin-bottom: 20px;">
      <button 
        @click="addReading" 
        style="padding: 12px 24px; background: #fbbf24; color: #000; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; font-size: 16px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);"
      >
        ⚡ Simulate Solar Reading
      </button>
    </div>

    <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); border: 1px solid #e5e7eb; height: 400px;">
      <Line v-if="loaded" :data="chartData" :options="chartOptions" />
      <p v-else style="text-align: center; color: #888; margin-top: 100px;">Loading data...</p>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { Line } from 'vue-chartjs';
import { Chart as ChartJS, CategoryScale, LinearScale, PointElement, LineElement, Title, Tooltip, Legend } from 'chart.js';

// Register Chart.js components
ChartJS.register(CategoryScale, LinearScale, PointElement, LineElement, Title, Tooltip, Legend);

const loaded = ref(false);
const readings = ref([]);

// Format the data for Chart.js
const chartData = computed(() => ({
  labels: readings.value.map(r => new Date(r.created_at).toLocaleTimeString()),
  datasets: [
    {
      label: 'Solar Power (Watts)',
      backgroundColor: '#fef3c7',
      borderColor: '#f59e0b',
      data: readings.value.map(r => r.watts),
      tension: 0.4, // Adds a nice curve to the line
      fill: true
    }
  ]
}));

const chartOptions = {
  responsive: true,
  maintainAspectRatio: false,
};

// GET data from Laravel API
const fetchReadings = async () => {
  try {
    const res = await fetch('/api/readings');
    readings.value = await res.json();
    loaded.value = true;
  } catch (error) {
    console.error("Error fetching data:", error);
  }
};

// POST new data to Laravel API
const addReading = async () => {
  // Generate a random wattage between 100 and 500
  const randomWatts = Math.floor(Math.random() * (500 - 100 + 1) + 100); 
  
  await fetch('/api/readings', {
    method: 'POST',
    headers: { 
      'Content-Type': 'application/json',
      'Accept': 'application/json'
    },
    body: JSON.stringify({ watts: randomWatts })
  });
  
  // Refresh the chart
  await fetchReadings();
};

// Load data when page opens
onMounted(() => {
  fetchReadings();
});
</script>

<style>
  body {
    background-color: #f9fafb;
  }
</style>