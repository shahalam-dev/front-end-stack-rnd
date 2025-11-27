<script>
    let isValid = $state(false)

    // function handleValid() {
    //   isValid = !isValid
    // }
</script>

<!-- <input type="button" value="reverse validation" onclick={handleValid}/> -->


{#if isValid}
<p>Valid</p>
{:else}
<p>Invalid</p>
{/if}
