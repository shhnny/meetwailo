// Messages for each situation. Keys match the dashboard's mascot_state, plus two for events.
export const mascotMessages = {
  empty: 'Nothing on your plate yet!',
  waiting: 'Good things take time.',
  overdue: "This one's taking a little longer.",
  all_caught_up: 'Look at you! All caught up!',
  added: "Got it! I'll keep an eye on this.",
  completed: "Yay! It's finally here!",
}

// Dashboard mascot_state -> Mascot component state
export const mascotStateFor = {
  empty: 'empty',
  waiting: 'waiting',
  overdue: 'overdue',
  all_caught_up: 'done',
}
