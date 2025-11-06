<script lang="ts">
  interface User {
    id: number;
    username: string;
    name: string;
    email: string;
    // Add other properties as needed
  }

  let userId = $state(1);
  let user = $state<User | null>(null);
  let error = $state<Error | null>(null);

  $effect(() => {
    // We read 'userId', so this runs when it changes
    user = null;
    error = null;

    fetch(`https://jsonplaceholder.typicode.com/users/${userId}`)
      .then(res => {
        if (!res.ok) throw new Error('Failed to fetch');
        return res.json();
      })
      .then(data => user = data as User)
      .catch(err => error = err);
  });


</script>


<select bind:value={userId}>
  <option value="1">User 1</option>
  <option value="2">User 2</option>
  <option value="3">User 3</option>
</select>

{#if error}
  <p style="color: red">Failed to load user.</p>
{:else if user}
  {user.username}
{:else}
  <p>Loading...</p>
{/if}
