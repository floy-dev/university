using BoardGames.Models;
using Microsoft.AspNetCore.Identity;
using Microsoft.AspNetCore.Identity.EntityFrameworkCore;
using Microsoft.EntityFrameworkCore;

namespace BoardGames.Data;

public class ApplicationDbContext(DbContextOptions<ApplicationDbContext> options)
    : IdentityUserContext<IdentityUser>(options)
{
    public DbSet<Game> Games => Set<Game>();
    public DbSet<ContactMessage> ContactMessages => Set<ContactMessage>();
    
    public DbSet<Schedule> Schedules => Set<Schedule>();

    protected override void OnModelCreating(ModelBuilder builder)
    {
        base.OnModelCreating(builder);
        builder.Entity<Game>(entity =>
        {
            entity.Property(game => game.Title).HasMaxLength(100).IsRequired();
            entity.Property(game => game.Category).HasMaxLength(50).IsRequired();
            entity.Property(game => game.Description).HasMaxLength(1000).IsRequired();
            entity.HasData(
                new Game { Id = 1, Title = "Лесные тропы", Category = "Стратегия", Description = "Прокладывайте маршруты и открывайте новые места", ImagePath = "~/data/1.jpg", MinPlayers = 2, MaxPlayers = 4, MinMinutes = 30, MaxMinutes = 45 },
                new Game { Id = 2, Title = "Город мастеров", Category = "Для семьи", Description = "Стройте уютный город и обменивайтесь ресурсами", ImagePath = "~/data/2.jpg", MinPlayers = 2, MaxPlayers = 5, MinMinutes = 40, MaxMinutes = 60 },
                new Game { Id = 3, Title = "Слово за слово", Category = "Для компании", Description = "Объясняйте слова и ищите неожиданные ассоциации", ImagePath = "~/data/3.jpg", MinPlayers = 4, MaxPlayers = 8, MinMinutes = 20, MaxMinutes = 30 });
        });
        builder.Entity<ContactMessage>(entity =>
        {
            entity.Property(message => message.Name).HasMaxLength(100).IsRequired();
            entity.Property(message => message.Email).HasMaxLength(254).IsRequired();
            entity.Property(message => message.Message).HasMaxLength(5000).IsRequired();
            entity.HasIndex(message => message.CreatedAt);
        });
        
        builder.Entity<Schedule>(entity =>
        {
            entity.Property(schedule => schedule.Name).HasMaxLength(100).IsRequired();
            entity.Property(schedule => schedule.Day).HasMaxLength(20).IsRequired();
            entity.Property(schedule => schedule.Time).HasMaxLength(20).IsRequired();
            entity.Property(schedule => schedule.Level).HasMaxLength(50).IsRequired();
            entity.HasData(
                new Schedule { Id = 1, Day = "Пятница", Time = "19:00–22:00", Name = "Вечер знакомств", Level = "Новичкам" },
                new Schedule { Id = 2, Day = "Суббота", Time = "19:00–22:00", Name = "Семейная игротека", Level = "Опытным игрокам" },
                new Schedule { Id = 3, Day = "Суббота", Time = "19:00–22:00", Name = "Время стратегий", Level = "Опытным игрокам" },
                new Schedule { Id = 4, Day = "Воскресенье", Time = "19:00–22:00", Name = "Играем всей компанией", Level = "Всем желающим" });
        });
    }
}
