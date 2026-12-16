# Listener User Flow — Music Platform 

This flow shows how a listener enters the music catalog, searches or filters music, and starts playback. It follows the project vision and backlog: discovery, track search, genre filtering, track details, and play/pause are central to the listener journey. Album and artist views are shown as catalog navigation options where those entries are available.

```mermaid
flowchart TD
    Start([Start]) --> Home[Open homepage and music catalog]
    Home --> Explore{Search or browse?}

    Explore -->|Search| Search[Enter a query for a track, album, or artist]
    Explore -->|Browse| Browse[Browse catalog or select a genre filter]

    Search --> Results[View matching tracks, albums, and artists]
    Browse --> Results
    Results --> Found{Results found?}

    Found -->|No| Empty[Empty State: No tracks, albums, or artists found]
    Empty --> Recover{Choose an action?}
    Recover -->|Edit search or reset filters| Search
    Recover -->|Return to catalog| Home

    Found -->|Yes| Choose{Choose a result}
    Choose -->|Track| TrackDetail[Open track details]
    Choose -->|Album| AlbumDetail[Open album details and track list]
    Choose -->|Artist| ArtistDetail[Open artist details and catalog]

    TrackDetail --> PlayChoice{Start playback?}
    AlbumDetail --> SelectTrack[Select a track from the album]
    ArtistDetail --> SelectArtistTrack[Select a track from the artist catalog]
    SelectTrack --> PlayChoice
    SelectArtistTrack --> PlayChoice

    PlayChoice -->|Yes| Availability{Audio available?}
    PlayChoice -->|No| Results
    Availability -->|Yes| Player[Audio player: track starts playing]
    Availability -->|No| Unavailable[Show track unavailable message]
    Unavailable --> Results
    Player --> Controls[Use audio player controls: pause or resume]
    Controls --> Continue{Continue exploring?}
    Continue -->|Yes| Home
    Continue -->|No| End([End listening session])
```
