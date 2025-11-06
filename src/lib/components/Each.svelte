<script>
  let users = $state([
    { id: 1, name: 'Alice' },
    { id: 2, name: 'Bob' }
  ]);
</script>

{#each users as user, index}
  <p>{index}: {user.name}</p>
{/each}

<!-- With key for better performance -->
{#each users as user (user.id)}
  <p>{user.name}</p>
{/each}
