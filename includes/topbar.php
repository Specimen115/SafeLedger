<div class="topbar">
    <div class="greeting">
        Good <span id="time-greeting">Morning</span>, <?php echo htmlspecialchars(explode(' ', $user['full_name'])[0]); ?>
    </div>
    <div class="clock" id="top-clock"></div>
</div>
<script>
    const hour = new Date().getHours();
    const greetStr = hour < 12 ? 'Morning' : (hour < 18 ? 'Afternoon' : 'Evening');
    document.getElementById('time-greeting').innerText = greetStr;
</script>
