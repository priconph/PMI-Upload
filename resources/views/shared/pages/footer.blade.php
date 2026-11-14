<footer class="app-footer">
    <div class="float-end d-none d-sm-inline">
        <b id="footerTimer"></b>
    </div> 
    <strong>Pricon Microelectronics, Inc.</strong>&nbsp;
</footer>

<script type="text/javascript">
    setInterval( () => {
        var now = new Date();
        $("#footerTimer").text(now.toLocaleString('en-US', { timeZone: 'Asia/Manila' }));
    }, 1000);
</script>