package com.mmart.backend.controller;

import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.web.bind.annotation.*;

import com.mmart.backend.model.User;
import com.mmart.backend.repository.UserRepository;

@RestController
@CrossOrigin("*")
public class UserController {

    @Autowired
    private UserRepository repo;

    @PostMapping("/register")
    public User register(@RequestBody User user) {
        return repo.save(user);
    }

    @PostMapping("/login")
    public String login(@RequestBody User user) {

        User existingUser = repo.findByEmail(user.getEmail());

        if(existingUser == null) {
            return "Email not found";
        }

        if(existingUser.getPassword().equals(user.getPassword())) {
            return "Login Successful";
        } else {
            return "Wrong Password";
        }
    }
}