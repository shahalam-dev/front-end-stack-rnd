<script>
    let name = $state('')

    // function handleInput(e: HTMLInputElement) {
    //   name = (e.target as HTMLInputElement).value;
    // }
</script>

<!-- <input value={name} type="text" oninput={handleInput} /> -->
<input bind:value={name} />
<p>Hello {name}</p>
