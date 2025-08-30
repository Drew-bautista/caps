<template>
  <div class="dashboard-container">
    <!-- Summary Cards -->
    <div class="dashboard-cards">
      <div class="dashboard-card card-blue">
        <div class="dashboard-card-icon"><i class="mdi mdi-account-multiple"></i></div>
        <div class="dashboard-card-title">Total Users</div>
        <div class="dashboard-card-value">{{ stats.total_users }}</div>
      </div>
      <div class="dashboard-card card-pink">
        <div class="dashboard-card-icon"><i class="mdi mdi-account-clock"></i></div>
        <div class="dashboard-card-title">Pending Accounts</div>
        <div class="dashboard-card-value">{{ stats.pending_accounts }}</div>
      </div>
      <div class="dashboard-card card-purple">
        <div class="dashboard-card-icon"><i class="mdi mdi-shield-account"></i></div>
        <div class="dashboard-card-title">Admins</div>
        <div class="dashboard-card-value">{{ stats.admins + stats.lecturers }}</div>
      </div>
      <div class="dashboard-card card-green">
        <div class="dashboard-card-icon"><i class="mdi mdi-school"></i></div>
        <div class="dashboard-card-title">Students</div>
        <div class="dashboard-card-value">{{ stats.students }}</div>
      </div>
      <div class="dashboard-card card-yellow">
        <div class="dashboard-card-icon"><i class="mdi mdi-clipboard-list-outline"></i></div>
        <div class="dashboard-card-title">Posted Projects</div>
        <div class="dashboard-card-value">{{ stats.projects !== undefined ? stats.projects : 0 }}</div>
      </div>
    </div>

    <!-- Charts Row -->
    <div class="dashboard-charts-row">
      <div class="dashboard-chart-box">
        <div class="chart-title"><i class="mdi mdi-chart-line"></i> User Growth</div>
        <canvas id="userGrowthChart"></canvas>
      </div>
      <div class="dashboard-chart-box">
        <div class="chart-title"><i class="mdi mdi-chart-donut"></i> Status Breakdown</div>
        <canvas id="statusPieChart"></canvas>
      </div>
    </div>

    <!-- Activity and Notifications Row -->
    <div class="dashboard-bottom-row">
      <div class="dashboard-activity-box">
        <div class="section-title"><i class="mdi mdi-timeline-clock-outline"></i> Recent Activity Feed</div>
        <ul class="dashboard-activity-list timeline-list">
          <li v-for="(item, idx) in recentActivity" :key="idx" class="timeline-item">
            <div class="timeline-dot"></div>
            <div class="timeline-content">
              <span class="activity-time">{{ item.time }}</span>
              <span class="activity-text">{{ item.text }}</span>
            </div>
          </li>
        </ul>
      </div>
      <div class="dashboard-notif-box">
        <div class="section-title"><i class="mdi mdi-bell-ring-outline"></i> Notifications</div>
        <ul class="dashboard-notif-list timeline-list">
          <li v-for="(notif, idx) in notifications" :key="idx" class="timeline-item">
            <div class="timeline-dot notif-dot"></div>
            <div class="timeline-content">
              <span class="notif-time">{{ notif.time }}</span>
              <span class="notif-text">{{ notif.text }}</span>
            </div>
          </li>
        </ul>
      </div>
    </div>
  </div>
</template>

<script>
import axios from 'axios';
import { Chart, LineController, LineElement, PointElement, LinearScale, Title, CategoryScale, DoughnutController, ArcElement, Tooltip, Legend } from 'chart.js';

Chart.register(LineController, LineElement, PointElement, LinearScale, Title, CategoryScale, DoughnutController, ArcElement, Tooltip, Legend);

export default {
  name: 'AdminDashboard',
  data() {
    return {
      stats: {
        total_users: 0,
        pending_accounts: 0,
        admins: 0,
        students: 0,
        lecturers: 0,
      },
      recentActivity: [],
      notifications: [],
      userGrowthData: [],
      statusPieData: [],
    userGrowthChartInstance: null,
    statusPieChartInstance: null,
    }
  },
  mounted() {
    this.fetchStats();
    this.fetchRecentActivity();
    this.fetchNotifications();
    this.initCharts();
  },
  methods: {
    async fetchStats() {
      try {
        const res = await axios.get('/api/dashboard/stats');
        this.stats = res.data;
        this.statusPieData = [
          res.data.active,
          res.data.inactive,
          res.data.suspended,
          res.data.rejected
        ];
        this.userGrowthData = res.data.user_growth;
      } catch (e) {
        // fallback dummy data
        this.stats = {
          total_users: 100,
          pending_accounts: 5,
          admins: 2,
          students: 80,
          lecturers: 13,
          active: 85,
          inactive: 10,
          suspended: 3,
          rejected: 2
        };
        this.statusPieData = [85, 10, 3, 2];
        this.userGrowthData = [
          { month: 'Jan', count: 20 },
          { month: 'Feb', count: 30 },
          { month: 'Mar', count: 50 },
          { month: 'Apr', count: 70 },
          { month: 'May', count: 100 }
        ];
      }
      this.initCharts();
    },
    async fetchRecentActivity() {
      try {
        const res = await axios.get('/api/dashboard/activity');
        this.recentActivity = res.data;
      } catch (e) {
        // fallback dummy data
        this.recentActivity = [
          { time: '10:00 AM', text: 'User John registered.' },
          { time: '10:05 AM', text: 'Admin updated profile.' },
          { time: '10:10 AM', text: 'Lecturer created a course.' }
        ];
      }
    },
    async fetchNotifications() {
      try {
        const res = await axios.get('/api/dashboard/notifications');
        this.notifications = res.data;
      } catch (e) {
        // fallback dummy data
        this.notifications = [
          { time: '11:00 AM', text: '5 accounts pending approval.' },
          { time: '11:10 AM', text: 'System maintenance scheduled.' }
        ];
      }
    },
    initCharts() {
      // Destroy previous chart instances if they exist
      if (this.userGrowthChartInstance) {
        this.userGrowthChartInstance.destroy();
      }
      if (this.statusPieChartInstance) {
        this.statusPieChartInstance.destroy();
      }
      // User Growth Line Chart
      if (this.$el.querySelector('#userGrowthChart')) {
        this.userGrowthChartInstance = new Chart(this.$el.querySelector('#userGrowthChart'), {
          type: 'line',
          data: {
            labels: (this.userGrowthData || []).map(item => item.month),
            datasets: [{
              label: 'User Growth',
              data: (this.userGrowthData || []).map(item => item.count),
              borderColor: '#153059',
              backgroundColor: 'rgba(21,48,89,0.1)',
              tension: 0.4
            }]
          },
          options: {
            responsive: true,
            plugins: {
              legend: { display: false }
            }
          }
        });
      }
      // Status Pie Chart
      if (this.$el.querySelector('#statusPieChart')) {
        this.statusPieChartInstance = new Chart(this.$el.querySelector('#statusPieChart'), {
          type: 'doughnut',
          data: {
            labels: ['Active', 'Inactive', 'Suspended', 'Rejected'],
            datasets: [{
              data: this.statusPieData,
              backgroundColor: ['#2a9253', '#b07d4e', '#c0392b', '#e063a3'],
              borderWidth: 1
            }]
          },
          options: {
            responsive: true,
            plugins: {
              legend: { position: 'bottom' }
            }
          }
        });
      }
    }
  }
}
</script>

<style scoped>
@import url('https://cdn.jsdelivr.net/npm/@mdi/font@7.2.96/css/materialdesignicons.min.css');

.dashboard-bg {
  position: fixed;
  inset: 0;
  z-index: 0;
  background: linear-gradient(120deg, #f9fafd 60%, #eaf6ff 100%);
  overflow: hidden;
}
.dashboard-bg::before {
  content: '';
  position: absolute;
  top: 10%; left: 5%; width: 300px; height: 300px;
  background: radial-gradient(circle, #e063a355 0%, transparent 80%);
  border-radius: 50%;
  filter: blur(10px);
  z-index: 1;
}
.dashboard-bg::after {
  content: '';
  position: absolute;
  bottom: 8%; right: 8%; width: 250px; height: 250px;
  background: radial-gradient(circle, #2a529855 0%, transparent 80%);
  border-radius: 50%;
  filter: blur(12px);
  z-index: 1;
}

.dashboard-container {
  position: relative;
  z-index: 2;
  padding: 40px 3vw 30px 3vw;
  background: transparent;
  min-height: 100vh;
  font-family: 'Segoe UI', 'Roboto', Arial, sans-serif;
}
.dashboard-cards {
  display: flex;
  gap: 20px;
  margin-bottom: 30px;
}
.dashboard-card {
  flex: 1;
  background: rgba(255,255,255,0.80);
  border-radius: 18px;
  box-shadow: 0 8px 32px rgba(21,48,89,0.12);
  padding: 34px 20px 28px 20px;
  text-align: center;
  position: relative;
  overflow: hidden;
  transition: box-shadow 0.2s, transform 0.2s;
  backdrop-filter: blur(8px);
  border: 1.5px solid rgba(230,99,163,0.07);
  animation: fadeInUp 0.7s cubic-bezier(.23,1.01,.32,1) both;
}
.dashboard-card:hover {
  box-shadow: 0 16px 40px rgba(21,48,89,0.16);
  transform: translateY(-4px) scale(1.025);
}
.dashboard-card-icon {
  font-size: 2.7em;
  margin-bottom: 10px;
  color: #fff;
  width: 56px;
  height: 56px;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 50%;
  margin: 0 auto 12px auto;
  box-shadow: 0 2px 8px rgba(21,48,89,0.09);
  border: 2.5px solid #fff6;
}
.card-blue .dashboard-card-icon { background: linear-gradient(135deg,#1e3c72,#2a5298); }
.card-pink .dashboard-card-icon { background: linear-gradient(135deg,#e063a3,#ffb6b9); }
.card-purple .dashboard-card-icon { background: linear-gradient(135deg,#8f5fd7,#b197fc); }
.card-green .dashboard-card-icon { background: linear-gradient(135deg,#2a9253,#7be495); }
.card-yellow .dashboard-card-icon { background: linear-gradient(135deg,#ffe259,#ffa751); color: #7a4f01; }
.dashboard-card-title {
  font-size: 1.08em;
  color: #6c7a92;
  margin-bottom: 6px;
  font-weight: 600;
  letter-spacing: 0.2px;
  text-transform: uppercase;
}
.dashboard-card-value {
  font-size: 2.5em;
  font-weight: 700;
  color: #153059;
  letter-spacing: 1.5px;
  margin-bottom: 2px;
  text-shadow: 0 2px 8px #e063a31a;
}
@keyframes fadeInUp {
  from { opacity: 0; transform: translateY(30px); }
  to { opacity: 1; transform: none; }
}

.dashboard-charts-row {
  display: flex;
  gap: 20px;
  margin-bottom: 30px;
}
.dashboard-chart-box {
  flex: 1;
  background: rgba(255,255,255,0.82);
  border-radius: 18px;
  box-shadow: 0 8px 32px rgba(21,48,89,0.10);
  padding: 32px 28px 20px 28px;
  min-height: 340px;
  display: flex;
  flex-direction: column;
  align-items: stretch;
  position: relative;
  backdrop-filter: blur(7px);
  border: 1.5px solid rgba(21,48,89,0.06);
  animation: fadeInUp 0.9s cubic-bezier(.23,1.01,.32,1) both;
}
.chart-title {
  font-size: 1.13em;
  color: #2a5298;
  font-weight: 700;
  margin-bottom: 14px;
  display: flex;
  align-items: center;
  gap: 8px;
  letter-spacing: 0.2px;
  text-transform: uppercase;
}

.chart-title .mdi {
  font-size: 1.3em;
}

.dashboard-bottom-row {
  display: flex;
  gap: 20px;
}

.dashboard-activity-box, .dashboard-notif-box {
  flex: 1;
  background: rgba(255,255,255,0.82);
  border-radius: 18px;
  box-shadow: 0 8px 32px rgba(21,48,89,0.10);
  padding: 32px 20px 20px 20px;
  min-height: 340px;
  display: flex;
  flex-direction: column;
  position: relative;
  backdrop-filter: blur(7px);
  border: 1.5px solid rgba(230,99,163,0.05);
  animation: fadeInUp 1.1s cubic-bezier(.23,1.01,.32,1) both;
}

.section-title {
  font-size: 1.13em;
  color: #e063a3;
  font-weight: 700;
  margin-bottom: 14px;
  display: flex;
  align-items: center;
  gap: 8px;
  letter-spacing: 0.2px;
  text-transform: uppercase;
  border-bottom: 1.5px solid #f1e6f2;
  padding-bottom: 6px;
  margin-bottom: 16px;
}
.section-title .mdi {
  font-size: 1.3em;
}

.dashboard-activity-list, .dashboard-notif-list {
  margin: 0;
  padding: 0;
  list-style: none;
}
.timeline-list {
  position: relative;
  padding-left: 18px;
}
.timeline-item {
  display: flex;
  align-items: flex-start;
  margin-bottom: 18px;
  position: relative;
  animation: fadeInUp 1.2s cubic-bezier(.23,1.01,.32,1) both;
}
.timeline-dot {
  width: 13px;
  height: 13px;
  background: linear-gradient(135deg,#2a5298,#e063a3);
  border-radius: 50%;
  margin-right: 13px;
  margin-top: 0;
  align-self: center;
  box-shadow: 0 0 0 2px #fff, 0 2px 8px rgba(21,48,89,0.10);
  flex-shrink: 0;
  border: 2px solid #fff;
}
.notif-dot {
  background: linear-gradient(135deg,#e063a3,#ffa751);
}
.timeline-content {
  flex: 1;
}
.activity-time, .notif-time {
  color: #b0b8c9;
  font-size: 0.97em;
  margin-right: 12px;
  font-weight: 600;
  letter-spacing: 0.2px;
}
.activity-text, .notif-text {
  color: #153059;
  font-size: 1.13em;
  font-weight: 600;
  letter-spacing: 0.2px;
  line-height: 1.5;
}

</style>
